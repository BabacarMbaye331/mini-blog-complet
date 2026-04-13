<?php $titre = "Accueil" ?>

<?php ob_start() ?>

<div class="container mt-5">
    <div class="row  g-5 mb-5">
        <div class="col-md-6 ">
            <h1 class='fw-bold'>BLOD D'ARTICLES</h1>
            <p class='fs-5 opacity-75'>Veuillez vous connecter pour pouvoir ajouter, modifier ou supprimer des articles, ainsi que commenter les publications.</p>
            <button class="btn btn-secondary btn-md fs-5">Inscrire</button>
        </div>
        <div class="col-md-6">
            <h2>Connexion</h2>
            <form>
                <div class="form-group mb-4">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control">
                </div>
            <form>
                <div class="form-group">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control">
                </div>
                <div class="form-group">
                </div>
                <button type="submit" class="btn btn-lg btn-outline-secondary mt-4">Submit</button>
            </form>
        </div>
    </div>
</div>
   <!-- section des articles -->
    <section class="bg-light container-fluid py-5">

        <section class="container">
             <div class="d-flex justify-content-between">
                <div>
                    <h2>Nos articles</h2>
                    <p>Retrouvez ici les derniers articles publiés sur notre blog.</p>
                </div>
                <a href="" class='nav-link text-secondary'>+ Ajouter Articles</a>
            </div>

            <div class="g-5">
                <!-- blog des cartes -->
                <div class="row g-4 flex-wrap">

                    <!-- Card 1 -->
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="" class="card-img-top" alt="article" >
                            <div class="card-body">
                                <h5 class="card-title">Titre de l'article</h5>
                                <p class="card-text">
                                    Petit résumé de l'article pour donner envie de lire la suite.
                                </p>
                                <a href="#" class="btn btn-dark btn-sm">Lire plus</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="" class="card-img-top" alt="article">
                            <div class="card-body">
                                <h5 class="card-title">Titre de l'article</h5>
                                <p class="card-text">
                                    Petit résumé de l’article pour donner envie de lire la suite.
                                </p>
                                <a href="#" class="btn btn-dark btn-sm">Lire plus</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="" class="card-img-top" alt="article">
                            <div class="card-body">
                                <h5 class="card-title">Titre de l'article</h5>
                                <p class="card-text">
                                    Petit résumé de l’article pour donner envie de lire la suite.
                                </p>
                                <a href="#" class="btn btn-dark btn-sm">Lire plus</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mt-2">

                    <!-- Card 1 -->
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="" class="card-img-top" alt="article">
                            <div class="card-body">
                                <h5 class="card-title">Titre de l'article</h5>
                                <p class="card-text">
                                    Petit résumé de l’article pour donner envie de lire la suite.
                                </p>
                                <a href="#" class="btn btn-dark btn-sm">Lire plus</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="" class="card-img-top" alt="article">
                            <div class="card-body">
                                <h5 class="card-title">Titre de l'article</h5>
                                <p class="card-text">
                                    Petit résumé de l’article pour donner envie de lire la suite.
                                </p>
                                <a href="#" class="btn btn-dark btn-sm">Lire plus</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="" class="card-img-top" alt="article">
                            <div class="card-body">
                                <h5 class="card-title">Titre de l'article</h5>
                                <p class="card-text">
                                    Petit résumé de l’article pour donner envie de lire la suite.
                                </p>
                                <a href="#" class="btn btn-dark btn-sm">Lire plus</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </section>



<?php $content = ob_get_clean() ?>

<?php require_once('layout.php') ?>
