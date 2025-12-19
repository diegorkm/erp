-- Crea la base de datos desde cero (SQLite).

PRAGMA foreign_keys = ON;

BEGIN;

-- =========================
-- USUARIOS
-- =========================
CREATE TABLE IF NOT EXISTS users (
  id       INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT    NOT NULL UNIQUE,
  password TEXT    NOT NULL,
  role     TEXT    NOT NULL DEFAULT 'user'
);

-- =========================
-- TRABAJADORES (RRHH)
-- =========================
CREATE TABLE IF NOT EXISTS trabajadores (
  id        INTEGER PRIMARY KEY AUTOINCREMENT,
  nombre    TEXT    NOT NULL,
  rut       TEXT,
  cargo     TEXT,
  telefono  TEXT,
  direccion TEXT,
  sueldo    REAL,
  activo    INTEGER NOT NULL DEFAULT 1
);


-- =========================
-- PROVEEDORES (antes "tiendas")
-- =========================
CREATE TABLE IF NOT EXISTS tiendas (
  id     INTEGER PRIMARY KEY AUTOINCREMENT,
  nombre TEXT NOT NULL
);

-- =========================
-- PRODUCTOS / MATERIALES (inventario interno)
-- =========================
CREATE TABLE IF NOT EXISTS productos (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  nombre      TEXT    NOT NULL,
  descripcion TEXT,
  precio      REAL    NOT NULL DEFAULT 0,  -- costo interno o referencia
  stock       INTEGER NOT NULL DEFAULT 0
);

-- =========================
-- CATÁLOGO DEL PROVEEDOR (items por proveedor con precio)
-- =========================
CREATE TABLE IF NOT EXISTS tienda_items (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  tienda_id   INTEGER NOT NULL,
  producto_id INTEGER NOT NULL,
  precio      REAL    NOT NULL DEFAULT 0,

  FOREIGN KEY (tienda_id)   REFERENCES tiendas(id),
  FOREIGN KEY (producto_id) REFERENCES productos(id),

  UNIQUE (tienda_id, producto_id)
);

CREATE INDEX IF NOT EXISTS idx_tienda_items_tienda
  ON tienda_items(tienda_id);

CREATE INDEX IF NOT EXISTS idx_tienda_items_producto
  ON tienda_items(producto_id);

-- =========================
-- OBRAS
-- =========================
CREATE TABLE IF NOT EXISTS obras (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  nombre       TEXT NOT NULL,
  ubicacion    TEXT,
  fecha_inicio TEXT,
  fecha_fin    TEXT,
  estado       TEXT
);

-- =========================
-- MATERIALES ASIGNADOS / CONSUMIDOS EN OBRA
-- =========================
CREATE TABLE IF NOT EXISTS obra_materiales (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  obra_id     INTEGER NOT NULL,
  producto_id INTEGER NOT NULL,
  cantidad    REAL    NOT NULL DEFAULT 0,
  fecha       TEXT,

  FOREIGN KEY (obra_id)     REFERENCES obras(id),
  FOREIGN KEY (producto_id) REFERENCES productos(id)
);

CREATE INDEX IF NOT EXISTS idx_obra_materiales_obra
  ON obra_materiales(obra_id);

CREATE INDEX IF NOT EXISTS idx_obra_materiales_producto
  ON obra_materiales(producto_id);

-- =========================
-- GASTOS POR OBRA
-- =========================
CREATE TABLE IF NOT EXISTS gastos (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  obra_id     INTEGER,
  descripcion TEXT,
  monto       REAL    NOT NULL DEFAULT 0,
  fecha       TEXT,

  FOREIGN KEY (obra_id) REFERENCES obras(id)
);

CREATE INDEX IF NOT EXISTS idx_gastos_obra
  ON gastos(obra_id);

COMMIT;
