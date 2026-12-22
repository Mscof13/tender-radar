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

INSERT INTO buyers (name, city) VALUES
    ('City of Šabac', 'Šabac'),
    ('City of Belgrade', 'Belgrade'),
    ('City of Kraljevo', 'Kraljevo');

INSERT INTO tenders (title, buyer_id, value, deadline) VALUES
    ('Road repair', 1, 1250000, '2027-01-15'),
    ('School heating system', 2, 8400000, '2027-02-01'),
    ('Street lighting upgrade', 3, 3750000, '2026-12-10');