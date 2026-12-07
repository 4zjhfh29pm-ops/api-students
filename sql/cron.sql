UPDATE `groups`
SET deleted = 1
WHERE deleted = 0
	AND id NOT IN (
		SELECT DISTINCT group_id
		FROM students_groups INNER
		JOIN students ON students_groups.stud_id = students.id
		WHERE students.deleted = 0
);
