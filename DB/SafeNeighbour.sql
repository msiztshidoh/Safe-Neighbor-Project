/*Create Database*/
CREATE Database SafeNeighbourDb;
USE SafeNeighbourDb;

-- Create UserTable (Primary Key = UserId)
CREATE TABLE UserTable (
    UserId INT PRIMARY KEY auto_increment NOT NULL,
    Name VARCHAR(100) NOT NULL,
	SurnName VARCHAR(100) NOT NULL,
	User_Type VARCHAR(100) NOT NULL CHECK (User_Type IN ('Admin', 'Police_Officer')),
    User_Name VARCHAR(100) NOT NULL, /*Name.SurName*/
    Password VARCHAR(100) NOT NULL
    );
SELECT * FROM usertable;

    -- Create Incident (Primary Key = IncidentId)
    CREATE TABLE Incident (
    IncidentId INT NOT NULL AUTO_INCREMENT,
    Category VARCHAR(100) NOT NULL, 
    Description VARCHAR(255) NOT NULL,
    Incident_Place VARCHAR(255) NOT NULL,
    Latitude DECIMAL(10,8),
    Longitude DECIMAL(11,8),
    IncidentDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Status VARCHAR(100) NOT NULL DEFAULT 'NEW',
    Media BLOB,   /* Video or Photo */
    UserId INT,
    PRIMARY KEY (IncidentId),
    FOREIGN KEY (UserId) REFERENCES UserTable(UserId)
);
 select * from incident;

select * from incidenttable;  

-- Create Alerts_Table (Primary Key = AlertId)
CREATE TABLE Alerts_Table(
   AlertId INT NOT NULL AUTO_INCREMENT,
   Title VARCHAR(50) NOT NULL, 
   Description VARCHAR(255) NOT NULL,
   AlertDate DATE NOT NULL DEFAULT (CURRENT_DATE), 
   CreatedBy VARCHAR(100), /*Using UserName*/
   PRIMARY KEY (AlertId)
   );
   select * from alerts_table;
   
-- Create Report_Table (Primary Key = ReportId)
CREATE TABLE Report_Table(
   ReportId INT NOT NULL AUTO_INCREMENT primary key,
   Description VARCHAR(255) NOT NULL,  
   IncidentId INT,
   CreatedBy INT,
   FOREIGN KEY (IncidentId) REFERENCES Incident(IncidentId),
   FOREIGN KEY (CreatedBy ) REFERENCES UserTable(UserId)
   );
	select * from report_table;
   
-- Create Rating_Table (Primary Key = RatingId)
CREATE TABLE Rating_Table(
   RatingId INT NOT NULL AUTO_INCREMENT,
   RatingValue INT NOT NULL CHECK (RatingValue BETWEEN 1 AND 5), -- e.g., 1-5 stars
   Comment VARCHAR(255),
   PRIMARY KEY (RatingId),
   IncidentId Int,
   UserId Int,
   FOREIGN KEY (IncidentId) REFERENCES Incident(IncidentId),
   FOREIGN KEY (UserId) REFERENCES UserTable(UserId)
   );
    select * from rating_table;
    