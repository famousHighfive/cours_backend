const http = require('http')
const port = 3080
// const products = [
//     { id: 1, name: "Laptop Pro 15", category: "tech" },
//     { id: 2, name: "Wireless Headphones", category: "tech" },
//     { id: 3, name: "Smartphone X", category: "tech" },
//     { id: 4, name: "Men's Leather Jacket", category: "fashion" },
//     { id: 5, name: "Women's Sneakers", category: "fashion" },
//     { id: 6, name: "Smartwatch Series 5", category: "tech" },
//     { id: 7, name: "Classic Blue Jeans", category: "fashion" }
// ];

// const server = http.createServer((req, res) => {
//     const myUrl = new URL(req.url, `http://${req.headers.host}`)
//     // console.log(myUrl.pathname);

//     // HOME
//     if (req.method === 'GET' && myUrl.pathname === '/') {
//         res.writeHead(200, { 'Content-Type': 'application/json' });
//         return res.end(JSON.stringify({ msg: 'API is running' }))
//     } 
//     // ALL PRODUCTS
//     if (req.method === 'GET' && myUrl.pathname === '/products') {
//         res.writeHead(200, { 'Content-Type': 'application/json' });
//         return res.end(JSON.stringify(products))
//     } 
//     // SINGLE PRODUCT
//     if (req.method === 'GET' && myUrl.pathname) {
//         const isProduct = myUrl.pathname.split("/").filter(Boolean)[0]

//         if (isProduct === 'products') {
//             const productId = myUrl.pathname.split("/").filter(Boolean)[1]
//             const product = products.find(p => p.id === Number(productId))

//             if (!product) {
//                 res.writeHead(404, { 'Content-Type': 'text/html' });
//                 return res.end('404 Error')
//             }

//             res.writeHead(200, { 'Content-Type': 'application/json' });
//             return res.end(JSON.stringify(product))
//         }

//     }
//     // SEARCH
//     if (req.method === 'GET' && myUrl.pathname === '/search') {
//         const cat = myUrl.searchParams.get('q')
//         const limit = Number(myUrl.searchParams.get('limit'))
//         if (cat === 'tech') {
//             const responx = products.filter(p => p.category === cat)

//             const limited = limit ? responx.splice(0, limit) : responx
//             res.writeHead(200, { 'Content-Type': 'application/json' });
//             return res.end(JSON.stringify(limited))
//         }
//         // Erreur 404
//         res.writeHead(404, { 'Content-Type': 'text/html' });
//         return res.end('404 Error')
//     }
// })

// server.listen(port, () => {
//     console.log('Envoi tes requettes sur le port:', port);

// })

http.createServer((req, res) => {
    let body = '';

    req.on('data', (chunck) => {
        body += chunck
    });

    req.on('end', () => {
        console.log('Données reçues: ', body);
        res.end('OK');
    })
}).listen(port, () => {
    console.log("Le server ecoute sur le port: ", port)
})