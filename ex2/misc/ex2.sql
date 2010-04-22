DROP TABLE IF EXISTS favorite_colors;
DROP TABLE IF EXISTS person;
DROP TABLE IF EXISTS colors;
DROP TABLE IF EXISTS degrees;

CREATE TABLE degrees (
       type varchar(50),
       primary key (type)
) ENGINE = INNODB;

CREATE TABLE colors (
       color varchar(50),
       primary key (color)
) ENGINE = INNODB;

CREATE TABLE person (
       firstname varchar(100),
       lastname varchar(100),
       nickname varchar(100),
       degree varchar(50),
       primary key (firstname, lastname, nickname),
       foreign key (degree) references degrees (type)
) ENGINE = INNODB;

CREATE TABLE favorite_colors (
       firstname varchar(100),
       lastname varchar(100),
       nickname varchar(100),
       color varchar(50),
       primary key (firstname, lastname, nickname, color),
       foreign key (firstname, lastname, nickname) references person(firstname, lastname, nickname),
       foreign key (color) references colors(color)
) ENGINE = INNODB;

INSERT INTO colors VALUE ('Red');
INSERT INTO colors VALUE ('Green');
INSERT INTO colors VALUE ('Blue');
INSERT INTO colors VALUE ('Orange');
INSERT INTO colors VALUE ('Yellow');
INSERT INTO colors VALUE ('Purple');
INSERT INTO colors VALUE ('Black');
INSERT INTO colors VALUE ('Pink');
INSERT INTO colors VALUE ('Cyan');
INSERT INTO colors VALUE ('Gray');
INSERT INTO colors VALUE ('Other');

INSERT INTO degrees VALUE ('Associates of Arts');
INSERT INTO degrees VALUE ('Associates of Sciences');
INSERT INTO degrees VALUE ('Bachelor of Arts');
INSERT INTO degrees VALUE ('Bachelor of Sciences');
INSERT INTO degrees VALUE ('Master of Arts');
INSERT INTO degrees VALUE ('Master of Sciences');
INSERT INTO degrees VALUE ('Doctor of Philosophy');
INSERT INTO degrees VALUE ('Medical Doctor');
INSERT INTO degrees VALUE ('Juris Doctorate');
INSERT INTO degrees VALUE ('Other');

INSERT INTO person VALUES ('Ronald','McDonald','Mickey D','Associates of Arts');
INSERT INTO person VALUES ('Mark','McKelvy','Micky','Bachelor of Sciences');

INSERT INTO favorite_colors VALUES ('Mark','McKelvy','Micky','Blue');
INSERT INTO favorite_colors VALUES ('Ronald','McDonald','Mickey D','Red');
INSERT INTO favorite_colors VALUES ('Ronald','McDonald','Mickey D','Yellow');
