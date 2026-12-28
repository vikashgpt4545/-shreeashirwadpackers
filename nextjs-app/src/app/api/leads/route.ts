import { NextResponse } from "next/server";
import type { NextRequest } from "next/server";
import { z } from "zod";
import mysql from "mysql2/promise";
import fs from "node:fs";
import path from "node:path";

const leadSchema = z.object({
  name: z.string().trim().min(2, "Please enter your full name.").max(150),
  phone: z
    .string()
    .transform((v) => v.replace(/\D/g, ""))
    .refine((v) => v.length >= 10 && v.length <= 15, {
      message: "Please provide a valid 10-digit mobile number.",
    }),
  moving_from: z.string().trim().max(150).optional().default(""),
  moving_to: z.string().trim().max(150).optional().default(""),
  service_type: z
    .string()
    .trim()
    .max(100)
    .optional()
    .default("Residential Shifting"),
  message: z.string().trim().max(1000).optional().default(""),
  website_url_hp: z.string().optional().default(""),
});

async function saveLeadToMySQL(lead: {
  name: string;
  phone: string;
  moving_from: string;
  moving_to: string;
  service_type: string;
  message: string;
  source_url: string;
  ip_address: string;
  user_agent: string;
}) {
  if (!process.env.MYSQL_USER || !process.env.MYSQL_DATABASE) {
    return false;
  }
  let conn: mysql.Connection | null = null;
  try {
    conn = await mysql.createConnection({
      host: process.env.MYSQL_HOST || "localhost",
      port: Number(process.env.MYSQL_PORT || 3306),
      user: process.env.MYSQL_USER,
      password: process.env.MYSQL_PASSWORD || "",
      database: process.env.MYSQL_DATABASE,
      connectTimeout: 3000,
    });

    await conn.execute(`
      CREATE TABLE IF NOT EXISTS leads (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        phone VARCHAR(30) NOT NULL,
        moving_from VARCHAR(150) DEFAULT NULL,
        moving_to VARCHAR(150) DEFAULT NULL,
        service_type VARCHAR(100) DEFAULT 'Residential Shifting',
        message TEXT DEFAULT NULL,
        source_url VARCHAR(255) DEFAULT '/',
        ip_address VARCHAR(45) DEFAULT NULL,
        user_agent VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    `);

    await conn.execute(
      `INSERT INTO leads (name, phone, moving_from, moving_to, service_type, message, source_url, ip_address, user_agent)
       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)`,
      [
        lead.name,
        lead.phone,
        lead.moving_from,
        lead.moving_to,
        lead.service_type,
        lead.message,
        lead.source_url,
        lead.ip_address,
        lead.user_agent,
      ]
    );
    return true;
  } catch (err) {
    console.error("MySQL lead insert skipped (falling back to JSON):", err);
    return false;
  } finally {
    if (conn) await conn.end().catch(() => {});
  }
}

function saveLeadToJsonFallback(entry: Record<string, string>) {
  try {
    const baseDir = process.env.VERCEL
      ? "/tmp"
      : path.join(process.cwd(), "data");
    if (!fs.existsSync(baseDir)) fs.mkdirSync(baseDir, { recursive: true });
    const filePath = path.join(baseDir, "leads_backup.json");
    let existing: Record<string, string>[] = [];
    if (fs.existsSync(filePath)) {
      const raw = fs.readFileSync(filePath, "utf-8");
      existing = JSON.parse(raw) || [];
    }
    existing.push(entry);
    fs.writeFileSync(filePath, JSON.stringify(existing, null, 2), "utf-8");
    return true;
  } catch (err) {
    console.error("JSON lead backup error:", err);
    return false;
  }
}

async function sendLeadToWebhook(entry: Record<string, string>) {
  const webhookUrl = process.env.LEAD_WEBHOOK_URL;
  if (!webhookUrl) return false;
  try {
    const res = await fetch(webhookUrl, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(entry),
      signal: AbortSignal.timeout(4000),
    });
    return res.ok;
  } catch (err) {
    console.error("Lead webhook error:", err);
    return false;
  }
}

function escapeHtml(str: string): string {
  return str
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

function htmlFormResponse(title: string, message: string, backUrl: string, status: number) {
  const safeBack = backUrl.startsWith("/") || backUrl.startsWith("https://www.shreeashirwadpackers.com") ? backUrl : "/";
  const isOk = status >= 200 && status < 300;
  const html = `<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>${escapeHtml(title)}</title><style>body{font-family:system-ui,-apple-system,sans-serif;background:#f8fafc;color:#0f223d;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:20px}.card{max-width:520px;background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:32px;box-shadow:0 12px 30px rgba(15,34,61,.08);text-align:center}h1{font-size:1.5rem;margin:0 0 12px;color:${isOk ? "#065f46" : "#991b1b"}}p{color:#475569;line-height:1.6;margin:0 0 22px}.btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}a{padding:11px 20px;border-radius:999px;font-weight:700;text-decoration:none;font-size:.92rem}.primary{background:#ff6a28;color:#fff}.secondary{background:#0f223d;color:#fff}</style></head><body><div class="card"><h1>${escapeHtml(title)}</h1><p>${escapeHtml(message)}</p><div class="btns"><a class="primary" href="${escapeHtml(safeBack)}">Back to Page</a><a class="secondary" href="tel:+919835565233">Call +91 9835565233</a></div></div></body></html>`;
  return new NextResponse(html, {
    status,
    headers: { "Content-Type": "text/html; charset=utf-8" },
  });
}

export async function POST(request: NextRequest) {
  let isJsonRequest = true;
  let refererPath = "/";
  try {
    const contentType = request.headers.get("content-type") || "";
    isJsonRequest = contentType.includes("application/json");
    refererPath = request.headers.get("referer") || "/";
    let bodyObj: Record<string, string> = {};

    if (isJsonRequest) {
      bodyObj = await request.json();
    } else {
      const fd = await request.formData();
      fd.forEach((v, k) => {
        bodyObj[k] = typeof v === "string" ? v : "";
      });
    }

    // Normalize legacy HTML form field aliases across consolidated pages
    if (!bodyObj.moving_from) {
      bodyObj.moving_from =
        bodyObj.pickup_location || bodyObj.pickup || "";
    }
    if (!bodyObj.moving_to) {
      bodyObj.moving_to =
        bodyObj.drop_location || bodyObj.destination || "";
    }
    if (!bodyObj.service_type) {
      bodyObj.service_type = bodyObj.move_type || "Residential Shifting";
    }

    // Honeypot bot check
    if (bodyObj.website_url_hp && bodyObj.website_url_hp.trim() !== "") {
      const okMsg = "Thank you! Your quote request has been received.";
      return isJsonRequest
        ? NextResponse.json({ success: true, message: okMsg })
        : htmlFormResponse("Quote Request Received", okMsg, refererPath, 200);
    }

    const parsed = leadSchema.safeParse(bodyObj);
    if (!parsed.success) {
      const msg =
        parsed.error.issues[0]?.message ||
        "Please check your details and try again.";
      return isJsonRequest
        ? NextResponse.json({ success: false, message: msg }, { status: 400 })
        : htmlFormResponse("Please Check Your Details", msg, refererPath, 400);
    }

    const data = parsed.data;
    const source_url = refererPath.slice(0, 255);
    const ip_address = (
      request.headers.get("x-forwarded-for") ||
      request.headers.get("x-real-ip") ||
      ""
    )
      .split(",")[0]
      .trim()
      .slice(0, 45);
    const user_agent = (request.headers.get("user-agent") || "").slice(0, 250);

    const leadEntry = {
      timestamp: new Date().toISOString(),
      name: data.name,
      phone: data.phone,
      moving_from: data.moving_from,
      moving_to: data.moving_to,
      service_type: data.service_type,
      message: data.message,
      source_url,
      ip: ip_address,
    };

    const [savedMysql, sentWebhook] = await Promise.all([
      saveLeadToMySQL({
        name: data.name,
        phone: data.phone,
        moving_from: data.moving_from,
        moving_to: data.moving_to,
        service_type: data.service_type,
        message: data.message,
        source_url,
        ip_address,
        user_agent,
      }),
      sendLeadToWebhook(leadEntry),
    ]);

    const savedJson = process.env.VERCEL ? false : saveLeadToJsonFallback(leadEntry);

    if (!savedMysql && !sentWebhook && !savedJson) {
      console.error("Lead was not saved or delivered");
      const errMsg = "Unable to save your request. Please call +91 9835565233.";
      return isJsonRequest
        ? NextResponse.json({ success: false, message: errMsg }, { status: 503 })
        : htmlFormResponse("Call Our Helpline", errMsg, refererPath, 503);
    }

    const okMsg = `Thank you ${data.name}! Your quote request has been received. Our moving manager will contact you.`;
    return isJsonRequest
      ? NextResponse.json({ success: true, message: okMsg })
      : htmlFormResponse("Quote Request Received", okMsg, refererPath, 200);
  } catch (error) {
    console.error("Lead API error:", error);
    const errMsg = "Unable to process right now. Please call us directly at +91 9835565233.";
    return isJsonRequest
      ? NextResponse.json({ success: false, message: errMsg }, { status: 500 })
      : htmlFormResponse("Request Error", errMsg, refererPath, 500);
  }
}
