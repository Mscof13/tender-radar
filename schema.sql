DROP TABLE IF EXISTS contracts;
DROP TABLE IF EXISTS companies;
DROP TABLE IF EXISTS tenders;
DROP TABLE IF EXISTS buyers;

CREATE TABLE buyers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL
);

CREATE TABLE tenders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    buyer_id INT NOT NULL,
    value DECIMAL(15,2) NOT NULL,
    deadline DATE NOT NULL,
    FOREIGN KEY (buyer_id) REFERENCES buyers(id)
);

CREATE TABLE companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL
);

CREATE TABLE contracts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tender_id INT NOT NULL UNIQUE,
    company_id INT NOT NULL,
    value DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (tender_id) REFERENCES tenders(id),
    FOREIGN KEY (company_id) REFERENCES companies(id)
);

INSERT INTO buyers (name, city) VALUES
    ('City of Šabac', 'Šabac'),
    ('City of Belgrade', 'Belgrade'),
    ('City of Kraljevo', 'Kraljevo');

INSERT INTO tenders (title, buyer_id, value, deadline) VALUES
    ('Road repair', 1, 1250000, '2027-01-15'),
    ('School heating system', 2, 8400000, '2027-02-01'),
    ('Street lighting upgrade', 3, 3750000, '2026-12-10');

INSERT INTO companies (name, city) VALUES
    ('Example Build', 'Šabac'),
    ('Sample Electric', 'Novi Sad'),
    ('Demo Roads', 'Niš'),
    ('Test Medical', 'Belgrade'),
    ('Mock IT Solutions', 'Kragujevac');