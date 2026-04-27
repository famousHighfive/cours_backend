import express from 'express'
import USERS from './data/USERS.json' with {type: 'json'};

const app = express();
const port = 3000;

const datas = [

  { "id": 1, "name": "Alice", "role": "Admin" },

  { "id": 2, "name": "Bob", "role": "Editor" },

  { "id": 3, "name": "Charlie", "role": "User" },

  { "id": 4, "name": "Diana", "role": "Moderator" },

  { "id": 5, "name": "Ethan", "rôle": "Guest" }

]
 

// Middleware JSON ( parse auto le body JSON)
app.use(express.json());

app.get('/', (req, res) => {
    res.status(200).send(" Bienvenue sur l'API (Express)")
});

app.get('/health', (req, res) => {
    res.status(200).json({status: "ok"})
});

app.post('/echo', (req, res) => {
    res.status(200).json({received: req.body});
});

// Exo : retourner tous les utilisateurs sur la route users
app.get('/users', (req, res) => {
    const page = parseInt(req.query.page ?? 1);
    const limit = parseInt(req.query.limit ?? 5);

    if(page < 1 || limit < 1){
        return res.status(400).json({error: "La page et la limit doivent etre >= 1 "})
    }

    const start = (page - 1) * limit;
    const items = USERS.slice(start, start+limit);

    return res.status(200).json({
        page,
        limit,
        total: USERS.length,
        items
    });
    // res.status(200).send(datas)
});

// Exo : sur la route user je donne le role du user
// app.post('/user', (req, res) => {
//     const useRol = datas.find(u => u.name === req.body.name)
//     if(!useRol) {
//         return res.status(404).send("Error 404")
//     }
//     res.status(200).send(`L'utilisateur a pour role : ${useRol.role}`)
//     // res.status(200).json({role: useRol.role})
// })

// app.get('/articles/:id', (req, res) => {
//     res.json({params: req.params});
// });

// Afficher un user par son id
// app.get('/users/:id', (req, res) => {
//     const ID = req.params.id
//     const user = datas.find(u => u.id === parseInt(ID))
//     if(!user){
//         return res.status(404).json({msg: "Aucun user trouvé"})
//     }
//     res.status(200).json({msg: "success", user: user});
// });

// app.get('/users/:userId/role/:userRole/name/:userName', (req, res) => {
//     console.log(req.params);
//     const {userName, userRole} = req.params
//     console.log(userName, userRole);
    
//     res.json({msg: "test"})
// })



app.use((req, res) => {
    res.status(404).json({error: "Not found"});
});

app.listen(port, () => {
    console.log(`Serveur express démarré: http://localhost:${port}`);   
});