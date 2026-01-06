DROP DATABASE IF EXISTS MLRfini;

CREATE DATABASE IF NOT EXISTS MLRfini;
USE MLRfini;
# -----------------------------------------------------------------------------
#       TABLE : VIK_USER
# -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS VIK_USER
 (
   USER_ID CHAR(32) NOT NULL  ,
   USER_PASSWORD CHAR(32) NOT NULL  ,
   USER_NAME CHAR(32) NOT NULL  ,
   USER_FIRSTNAME CHAR(32) NOT NULL  ,
   USER_BIRTH_DATE DATE NOT NULL  ,
   USER_PHONE INTEGER(10) NOT NULL  ,
   USER_EMAIL CHAR(32) NOT NULL  ,
   USER_MEIDCAL_DOC_PATH CHAR(32) NULL  
   , PRIMARY KEY (USER_ID) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       TABLE : VIK_RAID
# -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS VIK_RAID
 (
   RAID_ID INTEGER(10) NOT NULL  ,
   USER_ID CHAR(32) NOT NULL  ,
   CLUB_ID INTEGER(4) NOT NULL  ,
   RAID_NAME CHAR(32) NOT NULL  ,
   RAID_START_INSC DATETIME NOT NULL  ,
   RAID_END_INSC DATETIME NOT NULL  ,
   RAID_START DATETIME NOT NULL  ,
   RAID_END DATETIME NOT NULL  ,
   RAID_CONTACT_INFO CHAR(64) NOT NULL  ,
   RAID_WEBSITE CHAR(255) NULL  ,
   RAID_ADDRESS CHAR(64) NULL  ,
   RAID_IMAGE CHAR(255) NULL  
   , PRIMARY KEY (RAID_ID) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       INDEX DE LA TABLE VIK_RAID
# -----------------------------------------------------------------------------


CREATE  INDEX I_FK_VIK_RAID_VIK_USER
     ON VIK_RAID (USER_ID ASC);

CREATE  INDEX I_FK_VIK_RAID_VIK_CLUB
     ON VIK_RAID (CLUB_ID ASC);

# -----------------------------------------------------------------------------
#       TABLE : VIK_RACE
# -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS VIK_RACE
 (
   RACE_ID INTEGER(10) NOT NULL  ,
   RAID_ID INTEGER(10) NOT NULL  ,
   RACE_ID_VIK_ALLOCATE INTEGER(5) NOT NULL  ,
   USER_ID CHAR(32) NOT NULL  ,
   RACE_NAME CHAR(32) NOT NULL  ,
   RACE_START DATETIME NOT NULL  ,
   RACE_END DATETIME NOT NULL  ,
   RACE_MIN_PARTICIPANT INTEGER(5) NOT NULL  ,
   RACE_MAX_PARTICIPANT INTEGER(5) NOT NULL  ,
   RACE_DIFFICULTY CHAR(255) NOT NULL  ,
   RACE_LICPRICE REAL(5,2) NOT NULL  ,
   RACE_ADDRESS CHAR(64) NOT NULL  ,
   RACE_PUCE BOOL NOT NULL  ,
   RACE_MIN_AGE INTEGER(2) NOT NULL  ,
   RACE_LIMIT_AGE INTEGER(2) NOT NULL  ,
   RACE_MAJOR_AGE INTEGER(2) NOT NULL  ,
   RACE_MIN_TEAM INTEGER(3) NULL  ,
   RACE_MAX_TEAM INTEGER(3) NULL  ,
   RACE_MAX_PARTICIPANT_TEAM INTEGER(3) NULL  ,
   RACE_MEAL_PRICE DECIMAL(13,2) NULL  
   , PRIMARY KEY (RACE_ID) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       INDEX DE LA TABLE VIK_RACE
# -----------------------------------------------------------------------------


CREATE  INDEX I_FK_VIK_RACE_VIK_RAID
     ON VIK_RACE (RAID_ID ASC);

CREATE  INDEX I_FK_VIK_RACE_VIK_RACE_TYPE
     ON VIK_RACE (RACE_ID_VIK_ALLOCATE ASC);

CREATE  INDEX I_FK_VIK_RACE_VIK_USER
     ON VIK_RACE (USER_ID ASC);

# -----------------------------------------------------------------------------
#       TABLE : VIK_TEAM
# -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS VIK_TEAM
 (
   TEAM_ID INTEGER(10) NOT NULL  ,
   RACE_ID INTEGER(10) NOT NULL  ,
   USER_ID CHAR(32) NOT NULL  ,
   TEAM_NAME CHAR(32) NOT NULL  ,
   TEAM_IMAGE CHAR(255) NULL  ,
   TEAM_BIB_NUMBER INTEGER(5) NOT NULL  ,
   TEAM_IS_PAID DECIMAL(13,2) NOT NULL  ,
   TEAM_TOTAL_TIME INTEGER(10) NULL  ,
   TEAM_TOTAL_POINT INTEGER(4) NULL  
   , PRIMARY KEY (TEAM_ID) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       INDEX DE LA TABLE VIK_TEAM
# -----------------------------------------------------------------------------


CREATE  INDEX I_FK_VIK_TEAM_VIK_RACE
     ON VIK_TEAM (RACE_ID ASC);

CREATE  INDEX I_FK_VIK_TEAM_VIK_USER
     ON VIK_TEAM (USER_ID ASC);

# -----------------------------------------------------------------------------
#       TABLE : VIK_CLUB
# -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS VIK_CLUB
 (
   CLUB_ID INTEGER(4) NOT NULL  ,
   USER_ID CHAR(32) NOT NULL  ,
   CLUB_NAME CHAR(32) NOT NULL  ,
   CLUB_ADDRESS CHAR(64) NOT NULL  ,
   CLUB_POSTAL_CODE INTEGER(5) NOT NULL  
   , PRIMARY KEY (CLUB_ID) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       INDEX DE LA TABLE VIK_CLUB
# -----------------------------------------------------------------------------


CREATE  INDEX I_FK_VIK_CLUB_VIK_USER
     ON VIK_CLUB (USER_ID ASC);

# -----------------------------------------------------------------------------
#       TABLE : VIK_RACE_TYPE
# -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS VIK_RACE_TYPE
 (
   RACE_ID INTEGER(5) NOT NULL  ,
   RACE_LABEL CHAR(20) NOT NULL  
   , PRIMARY KEY (RACE_ID) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       TABLE : VIK_ROLE
# -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS VIK_ROLE
 (
   ROLE_ID INTEGER(2) NOT NULL  ,
   ROLE_NAME CHAR(32) NOT NULL  
   , PRIMARY KEY (ROLE_ID) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       TABLE : VIK_PRICE_CATEGORIE
# -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS VIK_PRICE_CATEGORIE
 (
   PRIC_ID INTEGER(2) NOT NULL  ,
   RACE_ID INTEGER(10) NOT NULL  ,
   PRIC_AMOUNT INTEGER(2) NOT NULL  ,
   PRIC_MIN_AGE INTEGER(2) NOT NULL  ,
   PRIC_MAX_AGE INTEGER(2) NOT NULL  
   , PRIMARY KEY (PRIC_ID) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       INDEX DE LA TABLE VIK_PRICE_CATEGORIE
# -----------------------------------------------------------------------------


CREATE  INDEX I_FK_VIK_PRICE_CATEGORIE_VIK_RACE
     ON VIK_PRICE_CATEGORIE (RACE_ID ASC);

# -----------------------------------------------------------------------------
#       TABLE : VIK_PARTICIPATES_IN
# -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS VIK_PARTICIPATES_IN
 (
   TEAM_ID INTEGER(10) NOT NULL  ,
   USER_ID CHAR(32) NOT NULL  
   , PRIMARY KEY (TEAM_ID,USER_ID) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       INDEX DE LA TABLE VIK_PARTICIPATES_IN
# -----------------------------------------------------------------------------


CREATE  INDEX I_FK_VIK_PARTICIPATES_IN_VIK_TEAM
     ON VIK_PARTICIPATES_IN (TEAM_ID ASC);

CREATE  INDEX I_FK_VIK_PARTICIPATES_IN_VIK_USER
     ON VIK_PARTICIPATES_IN (USER_ID ASC);

# -----------------------------------------------------------------------------
#       TABLE : VIK_MEMBER
# -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS VIK_MEMBER
 (
   CLUB_ID INTEGER(4) NOT NULL  ,
   USER_ID CHAR(32) NOT NULL  ,
   MEMB_LICENSE_NUMBER INTEGER(20) NULL  
   , PRIMARY KEY (CLUB_ID,USER_ID) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       INDEX DE LA TABLE VIK_MEMBER
# -----------------------------------------------------------------------------


CREATE  INDEX I_FK_VIK_MEMBER_VIK_CLUB
     ON VIK_MEMBER (CLUB_ID ASC);

CREATE  INDEX I_FK_VIK_MEMBER_VIK_USER
     ON VIK_MEMBER (USER_ID ASC);

# -----------------------------------------------------------------------------
#       TABLE : VIK_HAS
# -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS VIK_HAS
 (
   ROLE_ID INTEGER(2) NOT NULL  ,
   USER_ID CHAR(32) NOT NULL  
   , PRIMARY KEY (ROLE_ID,USER_ID) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       INDEX DE LA TABLE VIK_HAS
# -----------------------------------------------------------------------------


CREATE  INDEX I_FK_VIK_HAS_VIK_ROLE
     ON VIK_HAS (ROLE_ID ASC);

CREATE  INDEX I_FK_VIK_HAS_VIK_USER
     ON VIK_HAS (USER_ID ASC);


# -----------------------------------------------------------------------------
#       CREATION DES REFERENCES DE TABLE
# -----------------------------------------------------------------------------


ALTER TABLE VIK_RAID 
  ADD FOREIGN KEY FK_VIK_RAID_VIK_USER (USER_ID)
      REFERENCES VIK_USER (USER_ID) ;


ALTER TABLE VIK_RAID 
  ADD FOREIGN KEY FK_VIK_RAID_VIK_CLUB (CLUB_ID)
      REFERENCES VIK_CLUB (CLUB_ID) ;


ALTER TABLE VIK_RACE 
  ADD FOREIGN KEY FK_VIK_RACE_VIK_RAID (RAID_ID)
      REFERENCES VIK_RAID (RAID_ID) ;


ALTER TABLE VIK_RACE 
  ADD FOREIGN KEY FK_VIK_RACE_VIK_RACE_TYPE (RACE_ID_VIK_ALLOCATE)
      REFERENCES VIK_RACE_TYPE (RACE_ID) ;


ALTER TABLE VIK_RACE 
  ADD FOREIGN KEY FK_VIK_RACE_VIK_USER (USER_ID)
      REFERENCES VIK_USER (USER_ID) ;


ALTER TABLE VIK_TEAM 
  ADD FOREIGN KEY FK_VIK_TEAM_VIK_RACE (RACE_ID)
      REFERENCES VIK_RACE (RACE_ID) ;


ALTER TABLE VIK_TEAM 
  ADD FOREIGN KEY FK_VIK_TEAM_VIK_USER (USER_ID)
      REFERENCES VIK_USER (USER_ID) ;


ALTER TABLE VIK_CLUB 
  ADD FOREIGN KEY FK_VIK_CLUB_VIK_USER (USER_ID)
      REFERENCES VIK_USER (USER_ID) ;


ALTER TABLE VIK_PRICE_CATEGORIE 
  ADD FOREIGN KEY FK_VIK_PRICE_CATEGORIE_VIK_RACE (RACE_ID)
      REFERENCES VIK_RACE (RACE_ID) ;


ALTER TABLE VIK_PARTICIPATES_IN 
  ADD FOREIGN KEY FK_VIK_PARTICIPATES_IN_VIK_TEAM (TEAM_ID)
      REFERENCES VIK_TEAM (TEAM_ID) ;


ALTER TABLE VIK_PARTICIPATES_IN 
  ADD FOREIGN KEY FK_VIK_PARTICIPATES_IN_VIK_USER (USER_ID)
      REFERENCES VIK_USER (USER_ID) ;


ALTER TABLE VIK_MEMBER 
  ADD FOREIGN KEY FK_VIK_MEMBER_VIK_CLUB (CLUB_ID)
      REFERENCES VIK_CLUB (CLUB_ID) ;


ALTER TABLE VIK_MEMBER 
  ADD FOREIGN KEY FK_VIK_MEMBER_VIK_USER (USER_ID)
      REFERENCES VIK_USER (USER_ID) ;


ALTER TABLE VIK_HAS 
  ADD FOREIGN KEY FK_VIK_HAS_VIK_ROLE (ROLE_ID)
      REFERENCES VIK_ROLE (ROLE_ID) ;


ALTER TABLE VIK_HAS 
  ADD FOREIGN KEY FK_VIK_HAS_VIK_USER (USER_ID)
      REFERENCES VIK_USER (USER_ID) ;

