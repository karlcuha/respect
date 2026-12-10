CREATE DATABASE IF NOT EXISTS eshop CHARACTER SET utf8mb4;
USE eshop;

CREATE TABLE catalog (
 id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
 title VARCHAR(200) NOT NULL,
 author VARCHAR(150) NOT NULL,
 price DECIMAL(10,2) NOT NULL,
 pubyear SMALLINT UNSIGNED NOT NULL
) ENGINE=InnoDB;
CREATE TABLE orders (
 id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
 order_id CHAR(32) NOT NULL UNIQUE,
 customer VARCHAR(150) NOT NULL,
 email VARCHAR(254) NOT NULL,
 phone VARCHAR(50) NOT NULL,
 address VARCHAR(255) NOT NULL,
 created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE ordered_items (
 id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
 order_id CHAR(32) NOT NULL,
 item_id INT UNSIGNED NOT NULL,
 quantity INT UNSIGNED NOT NULL,
 UNIQUE(order_id,item_id),
 FOREIGN KEY(order_id) REFERENCES orders(order_id),
 FOREIGN KEY(item_id) REFERENCES catalog(id)
) ENGINE=InnoDB;
CREATE TABLE admins (
 id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
 login VARCHAR(80) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 email VARCHAR(254) NOT NULL,
 created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE PROCEDURE spAddItemToCatalog(IN t VARCHAR(200), IN a VARCHAR(150), IN p DECIMAL(10,2), IN y SMALLINT UNSIGNED)
 INSERT INTO catalog(title,author,price,pubyear) VALUES(t,a,p,y);
CREATE PROCEDURE spGetCatalog()
 SELECT * FROM catalog ORDER BY id;
CREATE PROCEDURE spGetItemsForBasket(IN basket JSON)
 SELECT c.*, b.quantity FROM JSON_TABLE(basket, '$[*]' COLUMNS(
 item_id INT PATH '$.id', quantity INT PATH '$.quantity')) AS b
 JOIN catalog c ON c.id=b.item_id ORDER BY c.id;
CREATE PROCEDURE spSaveOrder(IN num CHAR(32), IN c VARCHAR(150), IN e VARCHAR(254), IN p VARCHAR(50), IN a VARCHAR(255))
 INSERT INTO orders(order_id,customer,email,phone,address) VALUES(num,c,e,p,a);
CREATE PROCEDURE spSaveOrderedItems(IN num CHAR(32), IN item INT UNSIGNED, IN qty INT UNSIGNED)
 INSERT INTO ordered_items(order_id,item_id,quantity) VALUES(num,item,qty);
CREATE PROCEDURE spGetOrders()
 SELECT order_id AS id, customer,email,phone,address,created FROM orders ORDER BY created DESC, orders.id DESC;
CREATE PROCEDURE spGetOrderedItems(IN num CHAR(32))
 SELECT c.*,i.quantity FROM ordered_items i JOIN catalog c ON c.id=i.item_id
 WHERE i.order_id=num ORDER BY i.id;
CREATE PROCEDURE spSaveAdmin(IN l VARCHAR(80), IN h VARCHAR(255), IN e VARCHAR(254))
 INSERT INTO admins(login,password,email) VALUES(l,h,e);
CREATE PROCEDURE spGetAdmin(IN l VARCHAR(80))
 SELECT * FROM admins WHERE login=l;
