-- Cloudflare D1 (SQLite) Schema for Online School Fees Payment System (ofms)

CREATE TABLE IF NOT EXISTS branch (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  branch TEXT NOT NULL,
  address TEXT NOT NULL,
  detail TEXT NOT NULL,
  delete_status TEXT NOT NULL DEFAULT '0'
);

CREATE TABLE IF NOT EXISTS fees_transaction (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  stdid TEXT NOT NULL,
  paid INTEGER NOT NULL,
  submitdate TEXT NOT NULL,
  transcation_remark TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS student (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  emailid TEXT NOT NULL,
  sname TEXT NOT NULL,
  joindate TEXT NOT NULL,
  about TEXT NOT NULL,
  contact TEXT NOT NULL,
  fees INTEGER NOT NULL,
  branch TEXT NOT NULL,
  balance INTEGER NOT NULL,
  delete_status TEXT NOT NULL DEFAULT '0'
);

CREATE TABLE IF NOT EXISTS user (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT NOT NULL,
  password TEXT NOT NULL,
  name TEXT NOT NULL,
  emailid TEXT NOT NULL,
  lastlogin TEXT NOT NULL
);

INSERT OR IGNORE INTO user (id, username, password, name, emailid, lastlogin)
VALUES (1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'Lewa', 'lewa@gmail.com', '0000-00-00 00:00:00');
