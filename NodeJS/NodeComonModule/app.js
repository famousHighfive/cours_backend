import http from 'http'
// import {URL} from 'url'
const baseUrl = 'http://localhost';
const port = 9000
// const parseUrl = url.parse(urlString)

const users = [
    {
        id: 1,
        name: "Alice Affoué",
        email: "alice@email.com"
    },
    {
        id: 2,
        name: "Jean Kouassi",
        email: "jean@email.com"
    },
    {
        id: 3,
        name: "Sophie Desmonde",
        email: "sophie@email.com"
    }
];

// createServer() crée un serveur.
// La fonction (request, response) s’exécute à chaque requête reçue.
// request → contient les infos de la requête (URL, méthode…)
// response → permet d’envoyer une réponse au client.

const server = http.createServer((request, response) => {
    const parseUrl = new URL(request.url, baseUrl)

    console.log(parseUrl);

    // response.writeHead(200, {'Content-Type': 'text/html; charset=utf-8'});
    // response.setHeader('Content-Type', 'text/html; charset=utf-8')
    response.setHeader('Content-Type', 'application/json')
    // response.statusCode = 200;
    // response.end(JSON.stringify(users))
    const urlId = request.url.split('/')
    if (request.url === '/') {
        response.statusCode = 200;
        response.end(JSON.stringify({ msg: "Good" }))
    } else if (request.url === '/users') {
        response.statusCode = 200;
        response.end(JSON.stringify(users))
    } else if (urlId[1] === 'users' && urlId[2]) {
        const myId = Number(urlId[2])
        const user = users.find(u => u.id === myId)
        if (user) {
            response.statusCode = 200;
            response.end(JSON.stringify(user))
        } else {
            response.statusCode = 404;
            response.end(JSON.stringify({ msg: "User pas trouvé" }))
        }
    } else {
        response.statusCode = 404;
        response.end(JSON.stringify({ msg: "Page non trouvée" }))
    }

})

// Le server ecoute sur un port donné
server.listen(port, () => {
    console.log(`le serveur ecoute sur le port ${port}`);

})



