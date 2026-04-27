// Import du modèle Article qui représente la collection "articles" dans MongoDB
import { Article } from "../models/Articles.js";

/*---------------------------------------------
Fonction qui permet de créer un article 
dans la base de données
----------------------------------------------*/
export const createArticle = async (payload) => {

        // Utilise Mongoose pour créer un nouvel article avec les données reçues
        // payload contient les informations comme title, content, etc.
        return await Article.create(payload);

}

/*---------------------------------------------
Fonction qui permet de récupérer un article
dans la base de données grâce à son ID
----------------------------------------------*/
export const getArticleById = async (id) => {

    // Utilise la méthode findById de Mongoose pour chercher l'article
    // dans la collection "articles" en utilisant son identifiant
    return Article.findOne({ _id: id })
    .populate('author', 'name email role');
    // return Article.findById(id); 

}

/*---------------------------------------------
Méthode pour supprimer un article
de la base de données grâce à son ID
----------------------------------------------*/
export const deleteArticleById = async (id) => {
    // Utilise la méthode findByIdAndDelete de Mongoose pour supprimer l'article    
    return Article.findByIdAndDelete(id);
}

/*--------------------------------------------------------
Méthode pour mettre à jour un article dans la base de données grâce à son ID
-------------------------------------------------------*/
export const updateArticleById = async (id, payload) => {
    // Utilise la méthode findByIdAndUpdate de Mongoose pour mettre à jour l'article
    // avec les nouvelles données contenues dans payload
    return Article.findByIdAndUpdate(id, payload, { 
        returnDocument: "after", // Retourne le document mis à jour
        runValidators: true // Exécute les validations du schéma lors de la mise à jour
    });
}

/*---------------------------------------------
Méthode pour lister les articles
avec pagination et recherche par mot-clé
----------------------------------------------*/
export const listArticles = async (page = 1, limit = 10, search) => {
    
    const safePage = Math.max(Number(page) || 1, 1);
    const safeLimit = Math.min(Math.max(Number(limit) || 10, 1), 50);

    const filter = {};
    if (search) {
        // recherche simple sur title (regex)
        filter.title = { $regex: search, $options: 'i' };
    }

    const [items, total] = await Promise.all([
        Article.find(filter)
        .sort({ createdAt: -1 })
        .skip((safePage - 1) * safeLimit)
        .limit(safeLimit),
        Article.countDocuments(filter)
    ]);

    return {
        items,
        meta: {
            page: safePage,
            limit: safeLimit,
            total
        }
    };
}