-- Create the database with proper character set
CREATE DATABASE IF NOT EXISTS university_feedback 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE university_feedback;

-- Create feedback table with quality labels
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    student_id VARCHAR(20) NULL,
    course ENUM('AIML', 'Data Science', 'Core') NOT NULL,
    quality_label ENUM('Worst', 'Poor', 'Average', 'Good', 'Excellent') NOT NULL,
    comments TEXT NULL,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45) NOT NULL,
    user_agent VARCHAR(255) NOT NULL,
    is_processed BOOLEAN DEFAULT FALSE,
    INDEX idx_email (email),
    INDEX idx_course (course),
    INDEX idx_quality (quality_label),
    INDEX idx_date (submission_date),
    INDEX idx_processed (is_processed)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create audit log table
CREATE TABLE IF NOT EXISTS feedback_audit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    feedback_id INT NOT NULL,
    action ENUM('CREATE', 'UPDATE', 'DELETE') NOT NULL,
    changed_by VARCHAR(100) DEFAULT 'system',
    change_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    old_data JSON NULL,
    new_data JSON NULL,
    FOREIGN KEY (feedback_id) REFERENCES feedback(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Updated triggers for audit logging with quality_label
DELIMITER //
CREATE TRIGGER after_feedback_insert
AFTER INSERT ON feedback
FOR EACH ROW
BEGIN
    INSERT INTO feedback_audit (feedback_id, action, new_data)
    VALUES (NEW.id, 'CREATE', JSON_OBJECT(
        'name', NEW.name,
        'email', NEW.email,
        'student_id', NEW.student_id,
        'course', NEW.course,
        'quality_label', NEW.quality_label,
        'comments', NEW.comments
    ));
END//

CREATE TRIGGER after_feedback_update
AFTER UPDATE ON feedback
FOR EACH ROW
BEGIN
    INSERT INTO feedback_audit (feedback_id, action, old_data, new_data)
    VALUES (NEW.id, 'UPDATE', JSON_OBJECT(
        'name', OLD.name,
        'email', OLD.email,
        'student_id', OLD.student_id,
        'course', OLD.course,
        'quality_label', OLD.quality_label,
        'comments', OLD.comments
    ), JSON_OBJECT(
        'name', NEW.name,
        'email', NEW.email,
        'student_id', NEW.student_id,
        'course', NEW.course,
        'quality_label', NEW.quality_label,
        'comments', NEW.comments
    ));
END//
DELIMITER ;

-- Update database user privileges
CREATE USER IF NOT EXISTS 'feedback_admin'@'localhost' IDENTIFIED BY 'SecurePassword123!';
GRANT INSERT, SELECT ON university_feedback.feedback TO 'feedback_admin'@'localhost';
GRANT INSERT ON university_feedback.feedback_audit TO 'feedback_admin'@'localhost';
FLUSH PRIVILEGES;