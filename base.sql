CREATE TABLE prefixes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    label TEXT NOT NULL,
    is_active INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE operation_types (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    name TEXT NOT NULL,
    description TEXT,
    is_active INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE fee_scales (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    operation_type_id INTEGER NOT NULL,
    min_amount REAL NOT NULL,
    max_amount REAL,
    flat_fee REAL NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (operation_type_id) REFERENCES operation_types(id) ON DELETE CASCADE
);

CREATE TABLE clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    phone TEXT NOT NULL UNIQUE,
    name TEXT,
    balance REAL NOT NULL DEFAULT 0,
    is_active INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE transactions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id INTEGER NOT NULL,
    operation_type_id INTEGER NOT NULL,
    amount REAL NOT NULL,
    fee REAL NOT NULL DEFAULT 0,
    reference TEXT NOT NULL UNIQUE,
    description TEXT,
    direction TEXT NOT NULL CHECK (direction IN ('credit','debit')),
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (client_id) REFERENCES clients(id),
    FOREIGN KEY (operation_type_id) REFERENCES operation_types(id)
);

INSERT INTO operation_types (code, name, description) VALUES
('deposit', 'Dépôt', 'Dépôt d’argent sur le compte'),
('withdrawal', 'Retrait', 'Retrait d’argent du compte'),
('transfer', 'Transfert', 'Transfert d’argent entre comptes');

INSERT INTO fee_scales (operation_type_id, min_amount, max_amount, flat_fee) VALUES
-- Dépôt (no fees)
(1, 0, 999999, 0),

-- Withdrawal fees
(2, 0, 10000, 100),
(2, 10001, 50000, 200),
(2, 50001, 100000, 500),
(2, 100001, 500000, 1000),
(2, 500001, 9999999, 2000),

-- Transfer fees
(3, 0, 10000, 50),
(3, 10001, 50000, 100),
(3, 50001, 100000, 300),
(3, 100001, 500000, 500),
(3, 500001, 9999999, 1000);

INSERT INTO prefixes (code, label) VALUES
('032', 'Orange Money'),
('033', 'Airtel Money'),
('034', 'Mvola'),
('037', 'Orange Money'),
('038', 'Mvola');

INSERT INTO clients (phone, name, balance) VALUES
('0331234567', 'Aina Rakoto', 500000),
('0379876543', 'Tiana Herizo', 250000),
('0335556677', 'Kanto Rajaona', 125000),
('0341122334', 'Tojo Manana', 75000),
('0340000999', NULL, 0);

INSERT INTO transactions (client_id, operation_type_id, amount, fee, reference, description, direction) VALUES
(1, 1, 50000, 0, 'DEP-001', 'test', 'credit'),
(1, 1, 75000, 0, 'DEP-002', 'test', 'credit'),
(1, 2, 10000, 100, 'WIT-001', 'Retrait Dahab', 'debit'),
(2, 3, 15000, 100, 'TRF-001', 'Vers Kanto', 'debit'),
(3, 1, 15000, 0, 'DEP-003', 'reception', 'credit'),
(1, 2, 50000, 200, 'WIT-002', 'retrait', 'debit');
