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

export async function POST(request: NextRequest) {
  try {
    const contentType = request.headers.get("content-type") || "";
    let bodyObj: Record<string, string> = {};

    if (contentType.includes("application/json")) {
      bodyObj = await request.json();
    } else {
      const fd = await request.formData();
      fd.forEach((v, k) => {
        bodyObj[k] = typeof v === "string" ? v : "";
      });
    }

    // Honeypot bot check
    if (bodyObj.website_url_hp && bodyObj.website_url_hp.trim() !== "") {
      return NextResponse.json({
        success: true,
        message: "Thank you! Your quote request has been received.",
      });
    }

    const parsed = leadSchema.safeParse(bodyObj);
    if (!parsed.success) {
      const msg =
        parsed.error.issues[0]?.message ||
        "Please check your details and try again.";
      return NextResponse.json({ success: false, message: msg }, { status: 400 });
    }

    const data = parsed.data;
    const source_url = (request.headers.get("referer") || "/").slice(0, 255);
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
      return NextResponse.json({ success: false, message: "Unable to save your request. Please call +91 9835565233." }, { status: 503 });
    }

    return NextResponse.json({
      success: true,
      message: `Thank you ${data.name}! Your quote request has been received. Our moving manager will contact you.`,
    });
  } catch (error) {
    console.error("Lead API error:", error);
    return NextResponse.json(
      {
        success: false,
        message:
          "Unable to process right now. Please call us directly at +91 9835565233.",
      },
      { status: 500 }
    );
  }
}
