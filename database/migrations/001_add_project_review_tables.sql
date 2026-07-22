-- Tables used by the project-group and review features but absent from the
-- original marks.sql export. Import this after database/private/marks.sql.

CREATE TABLE IF NOT EXISTS `group_header` (
  `group_header_id` int(11) NOT NULL AUTO_INCREMENT,
  `groupname` varchar(100) NOT NULL,
  `project_title` varchar(255) NOT NULL,
  `frontend` varchar(255) NOT NULL DEFAULT '',
  `backend` varchar(255) NOT NULL DEFAULT '',
  `academic_id` int(11) NOT NULL,
  `guide_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`group_header_id`),
  KEY `idx_group_academic_id` (`academic_id`),
  KEY `idx_group_guide_id` (`guide_id`),
  CONSTRAINT `fk_group_academic_id` FOREIGN KEY (`academic_id`) REFERENCES `academic_year` (`academic_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_group_guide_id` FOREIGN KEY (`guide_id`) REFERENCES `faculty` (`faculty_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `group_details` (
  `group_detail_id` int(11) NOT NULL AUTO_INCREMENT,
  `group_header_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  PRIMARY KEY (`group_detail_id`),
  UNIQUE KEY `uq_group_student` (`group_header_id`, `student_id`),
  KEY `idx_group_detail_student_id` (`student_id`),
  CONSTRAINT `fk_group_detail_header_id` FOREIGN KEY (`group_header_id`) REFERENCES `group_header` (`group_header_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_group_detail_student_id` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `review_header` (
  `review_header_id` int(11) NOT NULL AUTO_INCREMENT,
  `group_header_id` int(11) NOT NULL,
  `review_date` date NOT NULL,
  `review_comment` text DEFAULT NULL,
  PRIMARY KEY (`review_header_id`),
  KEY `idx_review_group_header_id` (`group_header_id`),
  CONSTRAINT `fk_review_group_header_id` FOREIGN KEY (`group_header_id`) REFERENCES `group_header` (`group_header_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `review_details` (
  `review_detail_id` int(11) NOT NULL AUTO_INCREMENT,
  `review_header_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `attendance` enum('Present','Absent') NOT NULL,
  PRIMARY KEY (`review_detail_id`),
  UNIQUE KEY `uq_review_student` (`review_header_id`, `student_id`),
  KEY `idx_review_detail_student_id` (`student_id`),
  CONSTRAINT `fk_review_detail_header_id` FOREIGN KEY (`review_header_id`) REFERENCES `review_header` (`review_header_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_review_detail_student_id` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
