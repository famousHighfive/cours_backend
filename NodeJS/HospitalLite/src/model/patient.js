/*------------------------------------------------
IMPORATION DE MONGOOSE
-------------------------------------------------*/
import mongoose from "mongoose";

/*------------------------------------------------
SCHEMA DE PATIENT
-------------------------------------------------*/
const patientSchema = new mongoose.Schema({
    name: {
        type: String,
        minLength: [3, 'Le nom doit contenir au moins 3 caractères.'],
        required: [true, 'Le nom du patient est obligatoire.']
    },
    age: {
        type: Number,
        min: [0, 'L\'âge doit être supérieur ou égal à 0.'],
        required: [true, 'L\'âge est obligatoire.']
    },
    gender: {
        type: String,
        enum: {
            values: ['M', 'F'],
            message: 'Le genre doit être "M" ou "F".'
        },
        required: [true, 'Le genre est obligatoire.']
    },
    disease: {
        type: String,
        required: [true, 'La maladie est obligatoire.']
    },
    city: {
        type: String,
        required: [true, 'La ville est obligatoire.']
    },
    admissionDate: {
        type: Date,
        required: [true, 'La date d\'admission est obligatoire.']
    },
    bill: {
        type: Number,
        min: [0, 'La facture doit être un nombre positif.'],
        required: [true, 'La facture est obligatoire.']
    }
});

/*------------------------------------------------
MODEL DE PATIENT
-------------------------------------------------*/
export const Patient = mongoose.model('Patients', patientSchema);

/*------------------------------------------------
DOCUMENT DE PATIENT
-------------------------------------------------*/