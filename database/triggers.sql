DELIMITER $$

CREATE TRIGGER trg_karyawan_insert
AFTER INSERT ON karyawan
FOR EACH ROW
BEGIN
    INSERT INTO tlog (Tanggal, Jam, Keterangan)
    VALUES (CURDATE(), CURTIME(), CONCAT('Data karyawan ditambahkan: ', NEW.Nama, ' (ID: ', NEW.Id, ')'));
END$$

CREATE TRIGGER trg_karyawan_update
AFTER UPDATE ON karyawan
FOR EACH ROW
BEGIN
    INSERT INTO tlog (Tanggal, Jam, Keterangan)
    VALUES (CURDATE(), CURTIME(), CONCAT('Data karyawan diubah: ', NEW.Nama, ' (ID: ', NEW.Id, ')'));
END$$

CREATE TRIGGER trg_karyawan_delete
AFTER DELETE ON karyawan
FOR EACH ROW
BEGIN
    INSERT INTO tlog (Tanggal, Jam, Keterangan)
    VALUES (CURDATE(), CURTIME(), CONCAT('Data karyawan dihapus: ', OLD.Nama, ' (ID: ', OLD.Id, ')'));
END$$

DELIMITER ;
