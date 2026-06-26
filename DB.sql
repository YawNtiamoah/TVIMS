-- -user
CREATE TABLE users (
	id INT AUTO_INCREMENT PRIMARY KEY, 
	full_name VARCHAR (50) NOT NULL, 
	username VARCHAR (50) NOT NULL, 
	password VARCHAR (255) NOT NULL, 
	role ENUM( 'admin', 'employee') NOT NULL, 
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- tasks 
CREATE TABLE tasks (
	id INT AUTO_INCREMENT PRIMARY KEY, 
	title VARCHAR (100) NOT NULL, 
	description TEXT, 
	assigned_to INT, 
	status ENUM( 'pending', 'in_progress', 'completed') DEFAULT 'pending', 
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	FOREIGN KEY (assigned_to) REFERENCES users (id)
);

CREATE TABLE notifications (
		id INT AUTO_INCREMENT PRIMARY KEY, 
		message TEXT NOT NULL,
		recipient INT NOT NULL,
		type VARCHAR(50) NOT NULL,
		date DATE NOT NULL,
		is_read BOOLEAN DEFAULT FALSE
	);

CREATE TABLE service_invoices (
	id INT AUTO_INCREMENT PRIMARY KEY,
	vehicle_id VARCHAR(100) NOT NULL,
	provider VARCHAR(100) NOT NULL,
	amount DECIMAL(12,2) NOT NULL,
	description TEXT NOT NULL,
	invoice_image VARCHAR(255),
	submitted_by INT NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	INDEX (vehicle_id),
	FOREIGN KEY (submitted_by) REFERENCES users(id)
);

CREATE TABLE recent_jobs (
	id INT AUTO_INCREMENT PRIMARY KEY,
	vehicle_id VARCHAR(100) NOT NULL,
	job_title VARCHAR(150) NOT NULL,
	provider VARCHAR(100) NOT NULL,
	date_completed DATE NOT NULL,
	cost DECIMAL(12,2),
	description TEXT NOT NULL,
	submitted_by INT NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	INDEX (vehicle_id),
	FOREIGN KEY (submitted_by) REFERENCES users(id)
);

CREATE TABLE vehicle_faults (
	id INT AUTO_INCREMENT PRIMARY KEY,
	vehicle_id VARCHAR(100) NOT NULL,
	fault_category VARCHAR(120) NOT NULL,
	priority ENUM('Low','Medium','High','Critical') NOT NULL DEFAULT 'Medium',
	date_reported DATE NOT NULL,
	reported_by VARCHAR(100) NOT NULL,
	description TEXT NOT NULL,
	status ENUM('Open','In Progress','Resolved') NOT NULL DEFAULT 'Open',
	submitted_by INT NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	INDEX (vehicle_id),
	INDEX (status),
	FOREIGN KEY (submitted_by) REFERENCES users(id)
);


-- password hash script
	-- // $pass = 123;
	-- 			// $pass = password_hash($pass, PASSWORD_DEFAULT);
	-- 			// echo $pass;
