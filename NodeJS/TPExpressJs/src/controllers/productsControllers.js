import products from "../data/products.js"

/*------------------------------------------------------------
1 - ALL PRODUCTS
------------------------------------------------------------*/
export const getAllProducts = (req, res) => {
    return res.status(200).send(products)
}

/*------------------------------------------------------------
2 - PRODUCTS avec PAGINATION / SEARCH / CATEGORY
------------------------------------------------------------*/
export const getProductQuery = (req, res) => {
    // Je declare des variable qui prendront le query params respectif...
    // Au cas ou il ne trouvera pas, ils prendront des valeurs par defaut
    const page = parseInt(req.query.page ?? 1);   // prend 1 par defaut
    const limit = parseInt(req.query.limit ?? 5);   // prend 5 par defaut
    const search = req.query.search ?? "";  // prend une chaine vide "" par defaut
    const category = req.query.category ?? "";  // prend une chaine vide "" par defaut

    // je vais appliquer les filtres avant de paginer 
    let filteredProducts = products;

    // filtrer par search
    if (search) {
        filteredProducts = filteredProducts.filter(p => p.name.toLowerCase().includes(search.toLowerCase()));
    }

    // filtrer par category
    if (category) {
        filteredProducts = filteredProducts.filter(p => p.category.toLowerCase() === category.toLowerCase());
    }

    // Gerer un cas d'erreur : bad request
    if (page < 1 || limit < 1) {
        return res.status(400).json({ error: "La page et la limite doivent etre supérieure a 1" })
    }

    // start pour calculer à partir de quel indice du tableau je dois commencer à prendre les éléments pour une page
    const start = (page - 1) * limit;
    const data = filteredProducts.slice(start, start + limit);

    return res.status(200).json({
        total: filteredProducts.length,
        page,
        limit,
        data
    });
}

/*------------------------------------------------------------
3 - ROUTES DYNAMIQUES - GET PRODUCT BY ID
------------------------------------------------------------*/
export const getProductById = (req, res) => {
    // je recupere le id avec req.params id
    const ID = req.params.id;
    const product = products.find(p => p.id === parseInt(ID));

    // Cas d'erreur : envoi 404
    if (!product) {
        return res.status(404).json({ error: `Aucun produit ne correspond a cet id ${ID}` })
    }

    // Au cas ou ca marche
    return res.status(200).json({ message: "Success", product: product });
}

/*------------------------------------------------------------
4 - AJOUTER UN PRODUIT
------------------------------------------------------------*/
export const addProduct = (req, res) => {
    // req.body me permet de recuperer les données du body
    const { name, price, category } = req.body

    // je crée un nouvel objet
    let newProduct = {
        id: products.length + 1,
        name: name,
        price: price,
        category: category
    }

    // Je fais un ajout sur le tableau products
    products.push(newProduct);
    return res.status(201).json({ message: "Produit ajouté avec succès", product: newProduct })
}

/*------------------------------------------------------------
MODIFIER UN PRODUIT
------------------------------------------------------------*/
export const editProduct = (req, res) => {
    const ID = req.params.id;
    const product = products.find(p => p.id === parseInt(ID));

    if (!product) {
        return res.status(404).json({ error: "Produit non trouvé" })
    }

    const { name, price, category } = req.body

    if (name !== undefined) product.name = name;
    if (price !== undefined) product.price = price;
    if (category !== undefined) product.category = category;

    return res.status(200).json({ message: "Produit modifié avec succès", product })
}

/*------------------------------------------------------------
DELETE UN PRODUIT
------------------------------------------------------------*/
export const deleteProduct = (req, res) => {
    const ID = parseInt(req.params.id);

    // Trouver l'index du produit
    const index = products.findIndex(p => p.id === ID);

    // Si produit non trouvé
    if (index === -1) {
        return res.status(404).json({ error: "Produit non trouvé" });
    }

    // Supprimer le produit du tableau
    const deletedProduct = products.splice(index, 1);

    return res.status(200).json({
        message: "Produit supprimé avec succès",
        product: deletedProduct[0]
    });
}

/*------------------------------------------------------------
STATS
------------------------------------------------------------*/
export const getStats = (req, res) => {
        // Nombre total de produits
    const totalProducts = products.length;

    // Compter les produits par catégorie
    const productsByCategory = {};      // je crée un objet vide

    // je parcours le tableau
    products.forEach(product => {
        const category = product.category;

        // si la catégorie existe déjà, j'incrémente
        if (productsByCategory[category]) {
            productsByCategory[category]++;
        } else {
            // sinon je linitialise a 1
            productsByCategory[category] = 1;
        }
    });

       return res.status(200).json({
        totalProducts,
        productsByCategory
    });
}