import app from "./app.js";

const port = 8080;

app.listen(port, () => {
    console.log(`Serveur démarré sur le PORT ${port}`);
});