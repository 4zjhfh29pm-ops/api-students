SELECT
	s.id,
	s.name,
	g.id AS group_id,
	g.name AS group_name
FROM students s
LEFT JOIN students_groups sg ON s.id = sg.stud_id
LEFT JOIN `groups` g ON sg.group_id = g.id
WHERE s.deleted = 0
	AND (g.deleted = 0 OR g.id IS NULL)
