import { Router } from "express";
import * as articlesController from "../controllers/articles.controller.js"
import {requireAuth} from "../middlewares/requireAuth.js";
import {requireRole} from "../middlewares/requireRole.js";

const router = Router();
 
router.get('/', articlesController.list);
router.get('/:id', articlesController.getOne);

router.post('/', requireAuth, articlesController.create);
router.delete('/:id',requireAuth, requireRole("admin"), articlesController.remove);
router.patch('/:id', requireAuth, articlesController.update);


export default router

