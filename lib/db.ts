import { DatabaseSync } from "node:sqlite";
import path from "node:path";
import fs from "node:fs";
import crypto from "node:crypto";

/**
 * Booyah Esports — data layer.
 * Real SQL database via Node's built-in `node:sqlite` — zero native
 * dependencies, works on any Node 22+ host. The database file lives in
 * ./data (set DATABASE_PATH to move it onto a persistent volume).
 */

const DB_PATH = process.env.DATABASE_PATH || path.join(process.cwd(), "data", "booyah.db");

const globalForDb = globalThis as unknown as { __booyahDb?: DatabaseSync };

export function getDb(): DatabaseSync {
  if (globalForDb.__booyahDb) return globalForDb.__booyahDb;

  fs.mkdirSync(path.dirname(DB_PATH), { recursive: true });
  const db = new DatabaseSync(DB_PATH);
  db.exec("PRAGMA journal_mode = WAL;");
  db.exec(`
    CREATE TABLE IF NOT EXISTS settings (
      key   TEXT PRIMARY KEY,
      value TEXT NOT NULL
    );
    CREATE TABLE IF NOT EXISTS tournaments (
      id         TEXT PRIMARY KEY,
      title      TEXT NOT NULL,
      game       TEXT NOT NULL,
      mode       TEXT NOT NULL,
      map        TEXT DEFAULT '',
      prize      TEXT DEFAULT '',
      entryType  TEXT NOT NULL DEFAULT 'free',
      entryFee   TEXT DEFAULT '',
      perKill    TEXT DEFAULT '',
      startAt    INTEGER NOT NULL,
      slots      INTEGER NOT NULL DEFAULT 0,
      filled     INTEGER NOT NULL DEFAULT 0,
      status     TEXT NOT NULL DEFAULT 'upcoming',
      rules      TEXT DEFAULT '',
      image      TEXT DEFAULT '',
      createdAt  INTEGER NOT NULL,
      updatedAt  INTEGER NOT NULL
    );
    CREATE TABLE IF NOT EXISTS messages (
      id        TEXT PRIMARY KEY,
      name      TEXT NOT NULL,
      email     TEXT NOT NULL,
      topic     TEXT NOT NULL,
      body      TEXT NOT NULL,
      ip        TEXT DEFAULT '',
      read      INTEGER NOT NULL DEFAULT 0,
      createdAt INTEGER NOT NULL
    );
    CREATE TABLE IF NOT EXISTS admin (
      id           INTEGER PRIMARY KEY,
      username     TEXT NOT NULL,
      passwordHash TEXT NOT NULL,
      createdAt    INTEGER NOT NULL
    );
  `);

  // Seed default admin exactly once (rajpapa / 28@AbhiBeta — change from the panel)
  const adminCount = (db.prepare("SELECT COUNT(*) AS c FROM admin").get() as { c: number }).c;
  if (adminCount === 0) {
    db.prepare(
      "INSERT INTO admin (id, username, passwordHash, createdAt) VALUES (1, ?, ?, ?)"
    ).run("rajpapa", hashPassword("28@AbhiBeta"), Date.now());
  }

  globalForDb.__booyahDb = db;
  return db;
}

/* ---------------- password hashing (scrypt) ---------------- */

export function hashPassword(password: string): string {
  const salt = crypto.randomBytes(16).toString("hex");
  const hash = crypto.scryptSync(password, salt, 64).toString("hex");
  return `scrypt:${salt}:${hash}`;
}

export function verifyPassword(password: string, stored: string): boolean {
  try {
    const [scheme, salt, hash] = stored.split(":");
    if (scheme !== "scrypt" || !salt || !hash) return false;
    const candidate = crypto.scryptSync(password, salt, 64);
    const expected = Buffer.from(hash, "hex");
    return candidate.length === expected.length && crypto.timingSafeEqual(candidate, expected);
  } catch {
    return false;
  }
}

export function randomId(prefix: string): string {
  return `${prefix}_${Date.now().toString(36)}${crypto.randomBytes(4).toString("hex")}`;
}
