(Mini Vending Meachine (simple CRUD))

This repository contains a minimal MVC scaffold under `app/` and a small CRUD example for `products` using SQLite for portability.

Quick start

firstly

In project root dir
run => composer update 

run=> composer dumautoload -o

change db_name , host , port, username,passs in 
config/config.php and phinx.php

run=> php vendor/bin/phinx migrate -e development --configuration=config/phinx.php


run=> php vendor/bin/phinx seed:run -e development --configuration=config/phinx.php --seed=CategorysSeeder

run=> php vendor/bin/phinx seed:run -e development --configuration=config/phinx.php --seed=MachinesSeeder

run=> php vendor/bin/phinx seed:run -e development --configuration=config/phinx.php --seed=RolesSeeder

run=> php vendor/bin/phinx seed:run -e development --configuration=config/phinx.php --seed=UsersSeeder

run=> php vendor/bin/phinx seed:run -e development --configuration=config/phinx.php --seed=TransactionsSeeder

run=> php vendor/bin/phinx seed:run -e development --configuration=config/phinx.php --seed=ProductUpdatedHistorySeeder










# phpPureMvc_VendingMachineApp
