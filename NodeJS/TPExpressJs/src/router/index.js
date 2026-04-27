import { Router } from "express";

import productsRoutes from './products.route.js';

const router = Router();

//  Middleware
router.use("/products", productsRoutes);

export default router;