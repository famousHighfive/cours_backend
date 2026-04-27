import {app} from './app.js';
import {connectDb} from './db/connect.js';

const PORT = process.env.PORT ?? 8080;

await connectDb()

app.listen(PORT, () => {
    console.log(`Server is running on port ${PORT}`);
});