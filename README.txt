[PHP 7.1 호환 C모듈 실행 방법]

1. 프로젝트를 htdocs 아래에 둡니다.
   예) /Applications/mampstack-7.1.30-3/apache2/htdocs/C-Module

2. MySQL 실행 후 접속합니다.
   메인: http://localhost/C-Module/
   관리자: http://localhost/C-Module/manage/

3. 기본 DB 접속정보
   host: localhost
   port: 3307
   dbname: library_cmodule
   user: root
   password: xogml332

4. 첫 접속 시 data/mysql_schema.sql을 기준으로
   DB / 테이블 / 기본데이터가 자동 생성되고,
   기존 축약 스키마가 있으면 필요한 컬럼이 보완됩니다.

5. 기본 계정
   관리자: admin / 1234
   일반회원: student / 1234

[코드 흐름]
index.php
 -> config/DBConnection.php
 -> config/router.php
 -> controller/*.php
 -> models/*.php
 -> views/*.php

[주의]
- PHP 7.1 기준으로 작성되어 typed property, constructor property promotion 문법을 사용하지 않았습니다.
- 신규 도서등록 / 팝업관리 업로드 파일은 assets/uploads/books, assets/uploads/popups 아래에 저장됩니다.
