import app from './app.js';

/*------------------------------------------------------------
APP EXPRESS & PORT
------------------------------------------------------------*/
const port = 3000;

/*------------------------------------------------------------
ENVOI DES REQUETTES SUR LE PORT 3000
------------------------------------------------------------*/
app.listen(port, () => {
    console.log(`Serveur express démarré: http://localhost:${port}`);
});
