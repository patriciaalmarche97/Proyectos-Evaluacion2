CREATE DATABASE biblioteca;

CREATE TABLE "Libros" (
	"id"	INTEGER,
	"titulo"	TEXT NOT NULL,
	"autor"	TEXT NOT NULL,
	"categoria"	TEXT NOT NULL,
	"anio"	INTEGER NOT NULL,
	"disponible"	INTEGER NOT NULL,
	PRIMARY KEY("id" AUTOINCREMENT)
);

CREATE TABLE "Lectores" (
	"id"	INTEGER,
	"nombre"	TEXT NOT NULL,
	"telefono"	TEXT NOT NULL,
	PRIMARY KEY("id" AUTOINCREMENT)
);

CREATE TABLE "Prestamos" (
	"id"	INTEGER,
	"libro_id"	INTEGER NOT NULL,
	"lector_id"	INTEGER NOT NULL,
	"fecha_prestamo"	TEXT NOT NULL,
	"fecha_devolucion"	TEXT NOT NULL,
	PRIMARY KEY("id" AUTOINCREMENT),
	FOREIGN KEY("lector_id") REFERENCES "Lectores"("id"),
	FOREIGN KEY("libro_id") REFERENCES "Libros"("id")
);

INSERT INTO Libros (titulo, autor, categoria, anio, disponible) VALUES
('Don Quijote de la Mancha', 'Miguel de Cervantes', 'Novela', 1605, 1),
('La sombra del viento', 'Carlos Ruiz Zafón', 'Novela', 2001, 1),
('Cien años de soledad', 'Gabriel García Márquez', 'Realismo mágico', 1967, 1),
('1984', 'George Orwell', 'Ciencia ficción', 1949, 1),
('Rebelión en la granja', 'George Orwell', 'Sátira', 1945, 1),
('El principito', 'Antoine de Saint-Exupéry', 'Fantasía', 1943, 1),
('La metamorfosis', 'Franz Kafka', 'Ficción', 1915, 1),
('Orgullo y prejuicio', 'Jane Austen', 'Romance', 1813, 1),
('Crimen y castigo', 'Fiódor Dostoyevski', 'Drama', 1866, 1),
('Los miserables', 'Victor Hugo', 'Drama', 1862, 1),
('El código Da Vinci', 'Dan Brown', 'Misterio', 2003, 1),
('Ángeles y demonios', 'Dan Brown', 'Misterio', 2000, 1),
('Harry Potter y la piedra filosofal', 'J. K. Rowling', 'Fantasía', 1997, 1),
('Harry Potter y la cámara secreta', 'J. K. Rowling', 'Fantasía', 1998, 1),
('El señor de los anillos', 'J. R. R. Tolkien', 'Fantasía', 1954, 1),
('El hobbit', 'J. R. R. Tolkien', 'Fantasía', 1937, 1),
('Juego de tronos', 'George R. R. Martin', 'Fantasía', 1996, 1),
('Dune', 'Frank Herbert', 'Ciencia ficción', 1965, 1),
('Fundación', 'Isaac Asimov', 'Ciencia ficción', 1951, 1),
('Fahrenheit 451', 'Ray Bradbury', 'Ciencia ficción', 1953, 1),
('La isla del tesoro', 'Robert Louis Stevenson', 'Aventura', 1883, 1),
('Viaje al centro de la Tierra', 'Julio Verne', 'Aventura', 1864, 1),
('Veinte mil leguas de viaje submarino', 'Julio Verne', 'Aventura', 1870, 1),
('Drácula', 'Bram Stoker', 'Terror', 1897, 1),
('Frankenstein', 'Mary Shelley', 'Terror', 1818, 1),
('It', 'Stephen King', 'Terror', 1986, 1),
('El resplandor', 'Stephen King', 'Terror', 1977, 1),
('Asesinato en el Orient Express', 'Agatha Christie', 'Misterio', 1934, 1),
('Diez negritos', 'Agatha Christie', 'Misterio', 1939, 1),
('El nombre de la rosa', 'Umberto Eco', 'Misterio', 1980, 1),
('La casa de los espíritus', 'Isabel Allende', 'Novela', 1982, 1),
('Como agua para chocolate', 'Laura Esquivel', 'Romance', 1989, 1),
('Rayuela', 'Julio Cortázar', 'Novela', 1963, 1),
('El amor en los tiempos del cólera', 'Gabriel García Márquez', 'Romance', 1985, 1),
('La colmena', 'Camilo José Cela', 'Novela', 1951, 1),
('Nada', 'Carmen Laforet', 'Novela', 1945, 1),
('El camino', 'Miguel Delibes', 'Novela', 1950, 1),
('Platero y yo', 'Juan Ramón Jiménez', 'Poesía', 1914, 1),
('La Odisea', 'Homero', 'Épica', -700, 1),
('La Ilíada', 'Homero', 'Épica', -750, 1),
('El arte de la guerra', 'Sun Tzu', 'Estrategia', -500, 1),
('Sapiens', 'Yuval Noah Harari', 'Historia', 2011, 1),
('Homo Deus', 'Yuval Noah Harari', 'Ensayo', 2015, 1),
('Breves respuestas a las grandes preguntas', 'Stephen Hawking', 'Ciencia', 2018, 1),
('El origen de las especies', 'Charles Darwin', 'Ciencia', 1859, 1),
('Pensar rápido, pensar despacio', 'Daniel Kahneman', 'Psicología', 2011, 1),
('Hábitos atómicos', 'James Clear', 'Desarrollo personal', 2018, 1),
('El poder del ahora', 'Eckhart Tolle', 'Desarrollo personal', 1997, 1),
('Los pilares de la Tierra', 'Ken Follett', 'Novela histórica', 1989, 1),
('La catedral del mar', 'Ildefonso Falcones', 'Novela histórica', 2006, 1);