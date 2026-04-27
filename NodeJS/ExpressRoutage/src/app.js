import express from 'express';
import routes from './routes/index.js';

const app = express();


app.get('/', (req, res) => {
    res.status(200).json({message: "Bonjour Highfive 🚀🚀 !"})
});

app.use("/api", routes);

/*------------------------------------------------------------
MIDDLEWARE
------------------------------------------------------------*/
app.use((req, res) => {
    return res.status(404).json({message: "Page non trouvée !"});
})


export default app;