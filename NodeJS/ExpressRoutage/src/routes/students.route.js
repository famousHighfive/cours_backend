import { Router } from "express";
import { getAllStudents, getStudentById } from "../controllers/students.controller.js";

/*------------------------------------------------------------
UNE INSTANCE DE ROUTER ( peux remplacer app.get)
------------------------------------------------------------*/
const router = Router();

/*------------------------------------------------------------
ALL STUDENTS & PAGINATION
------------------------------------------------------------*/
router.get('/getAll', getAllStudents);

/*------------------------------------------------------------
ONE STUDENT BY ID
------------------------------------------------------------*/
router.get('/:id', getStudentById);


export default router;