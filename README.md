# PHP and MySQL Job Exercise

## About

PHP 5, MySQL and JavaScript take-home exercises from a 2010 LAMP developer job application: a validated form, two normalized databases and selection counts.

## Context

The exercise had three parts and a time limit of 24 hours, on a standard LAMP server. [`PHP Exercise-current.pdf`](PHP%20Exercise-current.pdf) has the full task.

Each exercise is a separate Eclipse PHP project with the same layout:

- `index.php` reads the POST data, does the database work and selects the view.
- `common/` has the classes (`user`, `color`, `degree`, `dbinfo`) and the validation script `user_validate.js`.
- `views/` has the page, the header and the footer.
- `misc/` has the SQL script and the schema diagram (exercises 2 and 3).

## Exercise 1

[`ex1`](ex1) shows a form with five inputs: first name, last name, nickname, favorite colors (a multiple select) and degree. The color and degree lists are fixed in `index.php`.

Before the form is sent, `user_validate.js` makes each empty input red. It shows one alert that lists all the missing inputs, and it moves the focus to the first one. After a valid POST, the same URL shows the values as text and a **Reset** button that goes back to the empty form. On the server, the `user` class does the same check. If an input is empty, the page shows the empty form again.

## Exercise 2

[`ex2`](ex2) adds the MySQL database `ex2`. [`misc/ex2.sql`](ex2/misc/ex2.sql) makes four InnoDB tables:

- `colors` (11 rows) and `degrees` (10 rows) have the values for the two select inputs.
- `person` has one row for each user. Its key is the first name, the last name and the nickname. Its `degree` column refers to `degrees`.
- `favorite_colors` has one row for each color that a user selects.

![Schema of the ex2 and ex3 databases](ex2/misc/ex2_schema.png)

The page reads the select values from the database. After a POST, `user::insert` adds the user and the colors with PDO prepared statements. It does not add a user that is already in the table or a value that is not in `colors` or `degrees`. At the bottom, the page shows the number of colors that no user selected and the number of degrees that no user selected.

## Exercise 3

[`ex3`](ex3) is a copy of exercise 2 that uses a second database, `ex3`, with the same tables. Below the counts of exercise 2, it shows the number of different colors and different degrees that users selected in the two databases together. When users selected all the colors and all the degrees of the `ex3` database, a JavaScript alert says "The test is complete."

## Setup

1. Make the MySQL databases `ex2` and `ex3`.
2. Run `ex2/misc/ex2.sql` in `ex2` and `ex3/misc/ex3.sql` in `ex3`. Each script also adds two sample users.
3. In `ex2/common/dbinfo.php` and `ex3/common/dbinfo.php`, replace the `"-"` user name and password with a MySQL account. The connection uses the socket `/var/run/mysqld/mysqld.sock`.
4. Put the three folders on a web server with PHP 5 and PDO MySQL.

Known limitations:

- `user_validate.js` uses `for each (... in ...)`, a Mozilla extension to JavaScript. Only old versions of Firefox accept it, and Node.js rejects it as a syntax error. In other browsers, the script does not load, and the form goes to the server without the client-side check.
- The pages show the user input without HTML escaping.
- The database names `ex2` and `ex3` are fixed in `index.php` and `common.php`.
