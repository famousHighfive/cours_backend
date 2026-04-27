import http from 'http'
const port = 8000

const products = [
    { id: 1, name: 'iPhone', category: 'tech' },
    { id: 2, name: 'Shoes', category: 'fashion' },
    { id: 3, name: 'Laptop', category: 'tech' },
    { id: 4, name: 'T-Shirt', category: 'fashion' },
]

function sendJSON(res, status, data) {
    res.writeHead(status, { 'Content-Type': 'application/json' });
    res.end(JSON.stringify(data))
}

http.createServer((req, res) => {
    const baseUrl = `http://${req.headers.host}`
    const myUrl = new URL(req.url, baseUrl);
    const pathname = myUrl.pathname
    const queryParamsLength = myUrl.searchParams.size
    const method = req.method
    
    const segments = pathname.split('/').filter(Boolean);
    const segmentsLength = segments.length

    // METHODE
    if(method === 'GET'){

    // HOME
    if (pathname === '/') {
        sendJSON(res, 200, { "message": 'API is running...' })
    }

    // CATEGORY
    if (pathname === "/products" && myUrl.searchParams.has('category') && queryParamsLength === 1) {
        const category = myUrl.searchParams.get('category').toLowerCase()
        const getProducts = products.filter(p => p.category === category)

        if(getProducts){
            sendJSON(res, 200, getProducts)
        }else{
            sendJSON(res, 404, { "message": 'Cette category est indisponible' })
        }
    }


    // ALL PRODUCTS
    if (pathname === '/products' && !queryParamsLength) {
        sendJSON(res, 200, products)
    }

    // SINGLE PRODUCT
    if (segmentsLength == 2 && segments[0] === "products" && segments[1]) {
        const id = parseInt(segments[1]);

        if (id) {
            const product = products.find(p => p.id == id);
            if (product) sendJSON(res, 200, product)
            else sendJSON(res, 404, { "message": `Aucun produit trouvé pour ${id}` })
        } else {
            sendJSON(res, 400, { "message": `URL erronéé. Merci de recommencer` })
        }
    }

    sendJSON(res, 404, { "message": 'Not Found !!!!!' })

    } else{
        sendJSON(res, 400, {"message": "Méthode HTTP non prise en charge."})
    }

}).listen(port, () => console.log('Serveur démarré sur le port 8000'))