import crypto from "node:crypto";
import { cookies } from "next/headers";
import { getDb, hashPassword, verifyPassword } from "./db";

/**
 * Admin authentication — signed session cookie + scrypt password hashes.
 * Default credentials: rajpapa / 28@AbhiBeta (change from Admin → Password).
 */

const COOKIE = "bh_admin";
const SESSION_MS = 1000 * 60 * 60 * 8; // 8 hours

function secret(): string {
  const db = getDb();
  const row = db.prepare("SELECT value FROM settings WHERE key = 'auth:secret'").get() as
    | { value: string }
    | undefined;
  if (row) return JSON.parse(row.value) as string;
  const s = crypto.randomBytes(32).toString("hex");
  db.prepare("INSERT INTO settings (key, value) VALUES ('auth:secret', ?)").run(JSON.stringify(s));
  return s;
}

function sign(payload: string): string {
  return crypto.createHmac("sha256", secret()).update(payload).digest("hex");
}

async function createSession(username: string): Promise<string> {
  const exp = Date.now() + SESSION_MS;
  const payload = `${exp}.${username}`;
  return `${payload}.${sign(payload)}`;
}

function verifySession(token: string | undefined): string | null {
  if (!token) return null;
  const parts = token.split(".");
  if (parts.length !== 3) return null;
  const [exp, username, sig] = parts;
  if (sign(`${exp}.${username}`) !== sig) return null;
  if (Number(exp) < Date.now()) return null;
  return username;
}

export type LoginResult = { ok: true } | { ok: false; error: string; lockedFor?: number };

export async function login(username: string, password: string): Promise<LoginResult> {
  const db = getDb();

  // brute-force lock: 5 fails → 10 min (per username, stored in settings)
  const db2 = db.prepare("SELECT value FROM settings WHERE key = 'auth:lock'").get() as
    | { value: string }
    | undefined;
  const lockState = db2 ? (JSON.parse(db2.value) as { fails: number; until: number }) : { fails: 0, until: 0 };
  if (lockState.until && Date.now() < lockState.until) {
    return { ok: false, error: "Too many attempts. Try again in a few minutes.", lockedFor: Math.ceil((lockState.until - Date.now()) / 60000) };
  }

  const row = db.prepare("SELECT username, passwordHash FROM admin WHERE username = ?").get(username) as
    | { username: string; passwordHash: string }
    | undefined;
  const ok = !!row && verifyPassword(password, row.passwordHash);

  if (!ok) {
    const fails = lockState.fails + 1;
    const next = { fails, until: fails >= 5 ? Date.now() + 10 * 60 * 1000 : 0 };
    db.prepare(
      "INSERT INTO settings (key, value) VALUES ('auth:lock', ?) ON CONFLICT(key) DO UPDATE SET value = excluded.value"
    ).run(JSON.stringify(next));
    return { ok: false, error: "Invalid username or password." };
  }

  db.prepare("DELETE FROM settings WHERE key = 'auth:lock'").run();
  const jar = await cookies();
  jar.set(COOKIE, await createSession(username), {
    httpOnly: true,
    sameSite: "lax",
    secure: process.env.NODE_ENV === "production",
    path: "/",
    maxAge: SESSION_MS / 1000,
  });
  return { ok: true };
}

export async function logout(): Promise<void> {
  const jar = await cookies();
  jar.delete(COOKIE);
}

export async function isAdmin(): Promise<boolean> {
  const jar = await cookies();
  return verifySession(jar.get(COOKIE)?.value) !== null;
}

export async function adminUsername(): Promise<string> {
  const username = verifySession((await cookies()).get(COOKIE)?.value);
  return username || "";
}

export async function changeCredentials(username: string, password: string): Promise<{ ok: boolean; error?: string }> {
  if (username.length < 3 || username.length > 40) return { ok: false, error: "Username must be 3–40 characters." };
  if (password.length < 8) return { ok: false, error: "Password must be at least 8 characters." };
  const db = getDb();
  db.prepare("UPDATE admin SET username = ?, passwordHash = ? WHERE id = 1").run(
    username,
    hashPassword(password)
  );
  return { ok: true };
}
