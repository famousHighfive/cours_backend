import { Router } from "express";
import  articlesRouter from "./articles.routes.js"
import authRouter from "./auth.routes.js";
const router = Router();
 
router.get("/health", (req, res) => res.json({data: {status: "ok"}}))
router.use("/articles", articlesRouter)
router.use("/auth", authRouter);
export default router
 

 