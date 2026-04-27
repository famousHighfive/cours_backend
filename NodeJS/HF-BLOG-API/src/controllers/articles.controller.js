// Import de la fonction qui permet de créer un article dans la base de données
import mongoose from "mongoose";
import { createArticle, deleteArticleById, getArticleById, updateArticleById, listArticles } from "../services/articles.service.js";

// Fonction qui vérifie si un id est un ObjectId MongoDB valide
const isValidObjectId = (id) => {
    return mongoose.Types.ObjectId.isValid(id);
}

/*---------------------------------------------
Controller pour créer un article
----------------------------------------------*/
export const create = async (req, res, next) => {
        try {

        // Affiche dans la console les données envoyées par le client
        console.log(req.body);

        // Appelle la fonction du service pour créer un article
        const article = await createArticle(req.body);

        // Retourne une réponse 201 (ressource créée) avec l'article
        return res.status(201).json(article);

    } catch (error) {

        // En cas d'erreur, on la transmet au middleware de gestion d'erreurs
        next(error);

    }

}


/*---------------------------------------------
Controller pour récupérer un article par son id
----------------------------------------------*/
export const getOne = async (req, res, next) => {
    try {

        // Récupère l'id dans les paramètres de l'URL
        const { id } = req.params;

        // Vérifie si l'id est un ObjectId valide
        if (!isValidObjectId(id)) {
            return res.status(400).json({ message: 'Invalid article id' });
        }

        // Recherche l'article dans la base de données
        const article = await getArticleById(id);

        // Si l'article n'existe pas on retourne une erreur 404
        if (!article) return res.status(404).json({ error: { message: "Article not found" } });

        // Si l'article existe on le retourne au client
        return res.status(200).json({ data: article });

    } catch (error) {

        // En cas d'erreur on la passe au middleware
        return next(error);

    }
}


/*---------------------------------------------
Controller pour supprimer un article par son id
----------------------------------------------*/
export const remove = async (req, res, next) => {
    try {

        // Récupère l'id dans les paramètres de l'URL
        const { id } = req.params;

        // Vérifie si l'id est un ObjectId valide
        if (!isValidObjectId(id)) {
            return res.status(400).json({ message: 'Invalid article id' });
        }

        const deleted = await deleteArticleById(id);

        if (!deleted) return res.status(404).json({ error: { message: "Article not found" } });

        return res.status(204).json({ message: "Article deleted successfully" });

    } catch (error) {
        return next(error);
    }
}


/*---------------------------------------------
Controller pour modifier un article par son id
----------------------------------------------*/
export const update = async (req, res, next) => {
    try {

        const { id } = req.params;

        if (!isValidObjectId(id)) {
            return res.status(400).json({ error: { message: "Invalid id" } });
        }

        const article = await updateArticleById(id, req.body);

        if (!article) return res.status(404).json({ error: { message: "Article not found" } });

        return res.status(200).json({ data: article });

    } catch (error) {
        return next(error);
    }
}


/*---------------------------------------------
Controller pour lister les articles
avec pagination et recherche
----------------------------------------------*/
export const list = async (req, res, next) => {
    try {
        
        const {page, limit, search} = req.query;

        const result = await listArticles(page, limit, search);

        return res.status(200).json({data: result.items, meta: result.meta});


    } catch (error) {
        return next(error);
    }
}





/*-----------------------------------
Route → Controller → Service → Model → MongoDB
------------------------------------*/