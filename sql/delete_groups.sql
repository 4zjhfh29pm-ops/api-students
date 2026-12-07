UPDATE `groups`
SET deleted = 1
WHERE id = :id
	AND deleted = 0
