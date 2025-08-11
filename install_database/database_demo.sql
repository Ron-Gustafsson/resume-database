CREATE TABLE users (
   user_id INTEGER NOT NULL AUTO_INCREMENT,
   name VARCHAR(128),
   email VARCHAR(128),
   password VARCHAR(128),
   PRIMARY KEY(user_id)
) ENGINE = InnoDB DEFAULT CHARSET=utf8;

ALTER TABLE users ADD INDEX(email);
ALTER TABLE users ADD INDEX(password);

CREATE TABLE Profile (
  profile_id INTEGER NOT NULL AUTO_INCREMENT,
  user_id INTEGER NOT NULL,
  first_name TEXT,
  last_name TEXT,
  email TEXT,
  headline TEXT,
  summary TEXT,
  PRIMARY KEY(profile_id),
  CONSTRAINT profile_ibfk_2
        FOREIGN KEY (user_id)
        REFERENCES users (user_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE Position (
  position_id INTEGER NOT NULL AUTO_INCREMENT,
  profile_id INTEGER,
  rank INTEGER,
  year INTEGER,
  description TEXT,
  PRIMARY KEY(position_id),
  CONSTRAINT position_ibfk_1
        FOREIGN KEY (profile_id)
        REFERENCES Profile (profile_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE Institution (
  institution_id INTEGER NOT NULL AUTO_INCREMENT,
  name VARCHAR(255),
  PRIMARY KEY(institution_id),
  UNIQUE(name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE Education (
  profile_id INTEGER,
  institution_id INTEGER,
  rank INTEGER,
  year INTEGER,
  CONSTRAINT education_ibfk_1
        FOREIGN KEY (profile_id)
        REFERENCES Profile (profile_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT education_ibfk_2
        FOREIGN KEY (institution_id)
        REFERENCES Institution (institution_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
  PRIMARY KEY(profile_id, institution_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO users (name, email, password)
VALUES ('DemoAdmin', 'admin@example.com', '$2a$12$RJKBuKTtSvrcHz7Y0aZtr.URqk2D39PXOA3CReOlXc1kYBExGFTOe');

INSERT INTO Institution (name) VALUES
('Helsinki Business College'),
('Metropolia University of Applied Sciences'),
('Tampere University of Applied Sciences'),
('Oulu University of Applied Sciences'),
('Turku Vocational Institute');

INSERT INTO Profile (user_id, first_name, last_name, email, headline, summary) VALUES
(1, 'Anna', 'Developer', 'anna.dev@example.com', 'Junior Software Developer', 'Motivated junior developer focusing on frontend technologies.'),
(1, 'Mikko', 'Sysadmin', 'mikko.sys@example.com', 'IT Support Specialist', 'Experienced in hardware troubleshooting and helpdesk operations.'),
(1, 'Sara', 'Code', 'sara.code@example.com', 'Fullstack Developer', 'Fullstack developer with Python and JavaScript background.'),
(1, 'Jari', 'Itkonen', 'jari.it@example.com', 'IT Support Technician', 'Handles software installation, basic networking and remote support.'),
(1, 'Emma', 'Tester', 'emma.test@example.com', 'QA Tester', 'Interested in test automation and bug tracking tools.'),
(1, 'Leo', 'Backend', 'leo.backend@example.com', 'Backend Developer', 'Building APIs with PHP and Node.js.'),
(1, 'Laura', 'Support', 'laura.support@example.com', 'Helpdesk Operator', 'Customer-focused IT support worker.'),
(1, 'Ville', 'Webdev', 'ville.web@example.com', 'Web Developer', 'HTML/CSS/JS enthusiast working on UI/UX.'),
(1, 'Elina', 'DBAdmin', 'elina.db@example.com', 'Database Administrator', 'Specializes in MySQL and data optimization.'),
(1, 'Timo', 'Network', 'timo.net@example.com', 'Network Technician', 'Maintains and configures local area networks.');

INSERT INTO Position (profile_id, rank, year, description) VALUES
(1, 1, 2024, 'Built frontend components with React.'),
(2, 1, 2023, 'Provided IT support in school environment.'),
(3, 1, 2024, 'Worked on backend APIs with Django.'),
(4, 1, 2022, 'Resolved software issues remotely.'),
(5, 1, 2023, 'Tested applications with Selenium.'),
(6, 1, 2025, 'Designed REST APIs.'),
(7, 1, 2021, 'Helped students with login and printing problems.'),
(8, 1, 2024, 'Developed websites with HTML, CSS, JS.'),
(9, 1, 2023, 'Optimized MySQL queries.'),
(10, 1, 2022, 'Installed and configured network equipment.');

INSERT INTO Education (profile_id, institution_id, rank, year) VALUES
(1, 1, 1, 2023),
(2, 2, 1, 2022),
(3, 3, 1, 2024),
(4, 1, 1, 2021),
(5, 5, 1, 2023),
(6, 4, 1, 2025),
(7, 5, 1, 2022),
(8, 2, 1, 2024),
(9, 3, 1, 2023),
(10, 4, 1, 2022);
