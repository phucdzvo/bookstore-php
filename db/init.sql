CREATE TABLE IF NOT EXISTS sach (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ten VARCHAR(200) NOT NULL,
  gia INT NOT NULL
);
INSERT INTO sach (ten, gia) VALUES
('Lap trinh PHP co ban', 120000),
('Docker cho nguoi moi', 150000),
('Git va GitHub', 99000);
