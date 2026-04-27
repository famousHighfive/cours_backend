export const logger = (req, res, next) => {
    const start = Date.now();

    // finish se declenche quand la reponse est envoyée
    res.on('finish', () => {
        const durationMs = Date.now() - start;
        const { method, originalUrl } = req;
        const { statusCode } = res;
        
        console.log(`${method} ${originalUrl} - ${statusCode} - ${durationMs}ms`);
    });
    next();
};