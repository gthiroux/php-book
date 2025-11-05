<?php

namespace Models;

use Exception;
use PDO;

/**
 * Get all books
 * @return array of objects
 */
class Book extends Database
{
	function getBooks()
	{

		$sql = "SELECT `books`.`id`, `name`, `description`, `id_categories`, `books`.`id_users`, COUNT(`likes`.`id`) as `nb_likes` FROM `books`
	LEFT JOIN `likes`
	ON `likes`.`id_books` = `books`.`id`
	GROUP BY `books`.`id`;
	";
		$queryExecute = $this->db->prepare($sql);
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_OBJ);
	}

	/**
	 * Get all books
	 * @param int $id id of the book
	 * @return object
	 */
	function getBook($id)
	{


		$sql = "SELECT * FROM `books` WHERE `id` = :id";
		$queryExecute = $this->db->prepare($sql);
		$queryExecute->bindValue(':id', $id, PDO::PARAM_INT);

		$queryExecute->execute();
		return $queryExecute->fetch(PDO::FETCH_OBJ);
	}

	/**
	 * Get all books of a user
	 * @param int $idUser id of the user
	 * @return array of objects
	 */
	function getBooksOfUser($idUser)
	{

		$sql = "SELECT * FROM `books` WHERE `id_users` = :idUser";
		$queryExecute = $this->db->prepare($sql);
		$queryExecute->bindValue(':idUser', $idUser, PDO::PARAM_INT);

		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_OBJ);
	}

	/**
	 * Get all books of a category
	 * @param int $idCategory id of the category
	 * @return array of objects
	 */
	function getBooksByCategory($idCategory)
	{

		$sql = "SELECT * FROM `books` WHERE `id_categories` = :idCategory";
		$queryExecute = $this->db->prepare($sql);
		$queryExecute->bindValue(':idCategory', $idCategory, PDO::PARAM_INT);

		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_OBJ);
	}

	/**
	 * Create a book
	 * @param string $name name of the book
	 * @param string $description description of the book
	 * @param int $idCategory id of the category
	 * @param int $idUser id of the user
	 * @return bool if the book is created
	 */
	function createBook($name, $description, $idCategory, $idUser)
	{

		$sql = "INSERT INTO `books`(`name`, `description`, `id_categories`, `id_users`) VALUES (:name, :description, :idCategory, :idUser)";
		$queryExecute = $this->db->prepare($sql);
		$queryExecute->bindValue(':name', $name, PDO::PARAM_STR);
		$queryExecute->bindValue(':description', $description, PDO::PARAM_STR);
		$queryExecute->bindValue(':idCategory', $idCategory, PDO::PARAM_INT);
		$queryExecute->bindValue(':idUser', $idUser, PDO::PARAM_INT);

		return $queryExecute->execute();
	}

	/**
	 * delete a book
	 * @param int $id id of the book
	 * @return bool if the book is deleted
	 */
	function deleteBook($id)
	{

		$sql = "DELETE FROM `books` WHERE `id` = :id";
		$queryExecute = $this->db->prepare($sql);
		$queryExecute->bindValue(':id', $id, PDO::PARAM_INT);

		return $queryExecute->execute();
	}
}
