
USE calc;

INSERT INTO `user` (`login`, `name`, `pwd_hash`) 
VALUES ('DO', 'Овсянникова Дарья Андреевна', '$2y$10$hIe0C2sVKhgZt0Z1W.dekOy6obnjn931CCNSocDbI4/WmsPKsZAC.');

INSERT INTO `operation` (`login`, `operation`, `x`, `y`, `z`) 
VALUES 
    ('DO', '+', 10, 5, 15),
    ('DO', '-', 20, 8, 12),
    ('DO', '*', 3, 7, 21);