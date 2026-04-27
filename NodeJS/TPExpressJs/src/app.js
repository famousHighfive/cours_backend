/*------------------------------------------------------------
IMPORTATIONS
------------------------------------------------------------*/
import express from 'express';
import routes from './router/index.js';
// import { logger } from './middlewares/logger.js';

/*------------------------------------------------------------
APP EXPRESS & PORT
------------------------------------------------------------*/
const app = express()

/*------------------------------------------------------------
MIDDLEWARE JSON - Activer express.json()
------------------------------------------------------------*/
app.use(express.json()); // il permet de lire le body et met le resultat dans req.body

// app.use(logger):

/*------------------------------------------------------------
LOGIQUES METIER
------------------------------------------------------------*/
app.use("/api", routes);
// app.use("/api",logger, routes);

/*------------------------------------------------------------
MIDDLEWARE JSON - Au cas ou aucun url ne passe
------------------------------------------------------------*/
app.use((req, res) => {
    res.status(404).json({ message: "Route non trouvée" });
});

export default app;