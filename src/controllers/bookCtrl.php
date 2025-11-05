<?php

$book = new Models\Book();

$dataBooks->getBooks();
foreach ($dataBooks as $book) {
    foreach ($book as $value) {
        echo ($value);
    }
}
render('bookList');
