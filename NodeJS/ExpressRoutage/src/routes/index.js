import { Router } from "express";

import studentsroutes from './students.route.js'
import coursesRoutes from './courses.route.js'
import enrollmentsRoutes from './enrollments.route.js'

const router = Router();

/*------------------------------------------------------------
MIDDLEWARE
------------------------------------------------------------*/
router.use("/students", studentsroutes);
router.use("/courses", coursesRoutes);
router.use("/enrollments", enrollmentsRoutes);

export default router;