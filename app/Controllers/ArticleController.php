<?php

    namespace App\Controllers;

    use Core\BaseController;
    use App\Models\ArticleModel;

    class ArticleController extends BaseController 
    {

        public function index() 
        {
            
            $articles = new ArticleModel();

            $data = [
                "title" => "Liste des Articles",
                "articles" => $articles->all()
            ];
            
            $this->render('article/index', $data);
        }
    }
    