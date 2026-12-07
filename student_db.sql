USE student_db;

CREATE TABLE student (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_matrik VARCHAR(20) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    telefon VARCHAR(20) NOT NULL,
    email VARCHAR (100) NOT NULL
);