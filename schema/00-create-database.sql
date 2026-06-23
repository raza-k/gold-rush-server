-- run as root

-- create the main database
CREATE DATABASE goldrushdb
DEFAULT CHARACTER SET utf8mb4;

-- switch to the new database
USE goldrushdb;

-- create the database user
CREATE USER 'goldrush'
IDENTIFIED BY 'goldrush';

-- grant privileges to the new user
GRANT ALL PRIVILEGES
ON `%`.*
TO 'goldrush';

-- flush to save
FLUSH PRIVILEGES;
