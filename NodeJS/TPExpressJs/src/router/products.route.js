import { Router } from "express";
import { addProduct, deleteProduct, editProduct, getAllProducts, getProductById, getProductQuery, getStats } from '../controllers/productsControllers.js';
import { isAdmin } from "../middlewares/authMiddleware.js";

/*------------------------------------------------------------
UNE INSTANCE DE ROUTER ( peux remplacer app.get)
------------------------------------------------------------*/
const router = Router();

/*------------------------------------------------------------
BONUS
------------------------------------------------------------*/
router.get('/stats', getStats);

/*------------------------------------------------------------
1 - ALL PRODUCTS
------------------------------------------------------------*/
router.get('/my-products', getAllProducts);

/*------------------------------------------------------------
2 - PRODUCTS avec PAGINATION / SEARCH / CATEGORY
------------------------------------------------------------*/
router.get('/', getProductQuery);

/*------------------------------------------------------------
3 - ROUTES DYNAMIQUES - GET PRODUCT BY ID
------------------------------------------------------------*/
router.get('/:id', getProductById);

/*------------------------------------------------------------
4 - AJOUTER UN PRODUIT
------------------------------------------------------------*/
router.post('/', isAdmin, addProduct);

/*------------------------------------------------------------
MODIFIER UN PRODUIT
------------------------------------------------------------*/
router.put('/:id', editProduct)

/*------------------------------------------------------------
DELETE UN PRODUIT
------------------------------------------------------------*/
router.delete('/:id', deleteProduct)



export default router;
