CREATE DATABASE IF NOT EXISTS portfolio_db;
USE portfolio_db;

CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    level INT NOT NULL CHECK (level BETWEEN 0 AND 100),
    category ENUM('Frontend', 'Backend', 'Database', 'DevOps') NOT NULL
);

CREATE TABLE experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    company VARCHAR(100) NOT NULL,
    period VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    technologies JSON NOT NULL
);

CREATE TABLE education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    degree VARCHAR(100) NOT NULL,
    school VARCHAR(100) NOT NULL,
    year VARCHAR(50) NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    technologies JSON NOT NULL,
    status ENUM('completed', 'in-progress', 'planning') NOT NULL,
    live_url VARCHAR(255) NOT NULL,
    github_url VARCHAR(255) NOT NULL
);

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    excerpt TEXT NOT NULL,
    date DATE NOT NULL,
    read_time VARCHAR(50) NOT NULL,
    tags JSON NOT NULL
);

-- Sample data
INSERT INTO skills (name, level, category) VALUES
('JavaScript', 90, 'Frontend'),
('React', 85, 'Frontend'),
('Node.js', 80, 'Backend'),
('MySQL', 75, 'Database'),
('AWS', 70, 'DevOps');

INSERT INTO experiences (title, company, period, description, technologies) VALUES
('Senior Full Stack Developer', 'TechCorp Inc.', '2021 - Present', 'Lead development of enterprise applications...', '["React", "Node.js", "AWS", "Docker"]'),
('Frontend Developer', 'WebSolutions Ltd.', '2018 - 2021', 'Developed responsive web applications...', '["React", "JavaScript", "CSS"]');

INSERT INTO education (degree, school, year, description) VALUES
('Bachelor of Science in Computer Science', 'University of Technology', '2014 - 2018', 'Graduated with honors...'),
('Certified Kubernetes Administrator', 'Linux Foundation', '2020', 'Completed certification...');

INSERT INTO projects (title, description, image, technologies, status, live_url, github_url) VALUES
('CyberBank Dashboard', 'A futuristic banking application...', 'https://placehold.co/400x250/0f172a/1e293b?text=CyberBank+Dashboard', '["React", "Node.js", "WebSockets"]', 'completed', '#', '#'),
('AI Chatbot', 'An intelligent chatbot for customer support...', 'https://placehold.co/400x250/0f172a/1e293b?text=AI+Chatbot', '["Python", "TensorFlow", "React"]', 'in-progress', '#', '#');

INSERT INTO articles (title, excerpt, date, read_time, tags) VALUES
('The Future of Web Development in 2024', 'Exploring the latest trends in web development...', '2024-03-15', '8 min read', '["Web Development", "Trends", "Future"]'),
('Mastering React Hooks', 'A deep dive into React Hooks...', '2024-01-10', '6 min read', '["React", "JavaScript", "Hooks"]');
