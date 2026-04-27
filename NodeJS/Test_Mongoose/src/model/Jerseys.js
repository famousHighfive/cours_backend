/*------------------------------------------------
IMPORATION DE MONGOOSE
-------------------------------------------------*/
import mongoose from "mongoose"

/*------------------------------------------------
SCHEMA DE PATIENT
-------------------------------------------------*/
const jerseySchema = new mongoose.Schema({
    name: {
        type: String,
        required: [true, 'Le nom du maillot est important']
    },
    size: {
        type: String,
        enum: {values: ['M', 'L', 'XL', '2XL'], message: 'La taille doit etre M, L, XL ou 2XL'},
        required: true
    },
    price: {
        type: Number,
        required: true
    }
});

/*------------------------------------------------
MODEL DE PATIENT
-------------------------------------------------*/
export const Jersey = mongoose.model("Jersey", jerseySchema);