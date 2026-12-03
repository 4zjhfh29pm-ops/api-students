UPDATE students
SET deleted = 1
WHERE id = ?
	AND deleted = 0;
