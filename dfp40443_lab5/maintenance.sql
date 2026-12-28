USE lab_loan;

-- 1:M: satu peralatan, banyak rekod penyelenggaraan | one item, many maintenance records
CREATE TABLE maintenance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    peralatan INT NOT NULL,
    tarikh DATE NOT NULL,
    catatan TEXT NULL,
    kos DECIMAL(8,2) NOT NULL DEFAULT 0.00 CHECK (kos >= 0),
    FOREIGN KEY (peralatan) REFERENCES equipment (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO maintenance (peralatan, tarikh, catatan, kos) VALUES
    (4, '2026-12-15', 'Ganti kabel USB rosak', 25.00),
    (7, '2026-12-18', 'Servis dan cuci sensor kamera', 180.50);
