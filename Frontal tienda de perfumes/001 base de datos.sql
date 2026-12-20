CREATE DATABASE "tienda_perfumes";

CREATE TABLE "categorias" (
	"id"	INTEGER,
	"nombre"	TEXT NOT NULL,
	PRIMARY KEY("id" AUTOINCREMENT)
);

CREATE TABLE "productos" (
	"id"	INTEGER,
	"nombre"	TEXT NOT NULL,
	"descripcion"	TEXT NOT NULL,
	"precio"	TEXT NOT NULL,
	"imagen"	TEXT,
	"stock"	INTEGER NOT NULL,
	"id_categoria"	INTEGER,
	PRIMARY KEY("id" AUTOINCREMENT)
);

CREATE TABLE "clientes" (
	"id"	INTEGER,
	"nombre"	TEXT NOT NULL,
	"email"	TEXT,
	"telefono"	TEXT,
	PRIMARY KEY("id" AUTOINCREMENT)
);

CREATE TABLE "pedidos" (
	"id"	INTEGER,
	"id_cliente"	INTEGER,
	"fecha"	TEXT NOT NULL,
	"total"	INTEGER,
	PRIMARY KEY("id" AUTOINCREMENT)
);

CREATE TABLE "detalle_pedido" (
	"id"	INTEGER,
	"id_pedido"	INTEGER,
	"id_producto"	INTEGER,
	"cantidad"	INTEGER NOT NULL,
	"precio"	INTEGER NOT NULL,
	PRIMARY KEY("id" AUTOINCREMENT)
);