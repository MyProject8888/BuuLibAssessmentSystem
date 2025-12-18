clone มาแล้วเข้าโฟล์เดอร์ app ใช้คำสั่ง docker run --rm -v $(pwd):/app composer install
copy .env.example เปลี่ยนชื่อเป็น .env แก้ข้อมูล

<p align="center"># DB_HOST=
# DB_PORT=
# DB_DATABASE=
# DB_USERNAME=
# DB_PASSWORD=</p>

DB_HOST ต้องตรงกับ serivce database
DB_PORT=3306
DB_DATABASE=ตั้งเอง
DB_USERNAME=ตั้งเอง
DB_PASSWORD=ตั้งเอง

และก็ copy .env มาว่างไว้ที่เดียวกับ docker-compose.yml

service name ทุกอันเปลี่ยน assess069-app -> exp. assess111-app
container_name เปลี่ยนชื่อ
denpends_on ดูให้ตรงด้วยกับ service แต่ละตัว
ืnetworks ด้วยเหมือนกันเปลี่ยนคล้ายๆ ของ service
เปลี่ยน port ตัวหน้าไม่ซ้ำกับคนอื่น

default.conf ในโฟล์เดอร์ docker แก้ fastcgi_pass assess-app:9000;
ตรง assess-app:9000 จะต้องตรงกับ service name App

ติดตั้ง flowbite chart โดยใช้คำสั่ง npm install apexcharts@3.46.0 --save
แล้วทำการ npm install และ npm run build ได้ละ gg
