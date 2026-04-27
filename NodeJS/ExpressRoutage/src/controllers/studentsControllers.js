import STUDENTS from '../data/students.json' with {type: "json"};
import ENROLLMENTS from '../data/enrollments.json' with {type: "json"}

/*------------------------------------------------------------
ALL STUDENTS & PAGINATION
------------------------------------------------------------*/
export const getAllStudents = (req, res) => {

    const page = parseInt(req.query.page ?? 1);
    const limit = parseInt(req.query.limit ?? 5);

    if(!page && !limit){
        res.status(200).json({msg: "success", datas: STUDENTS});
    }

    if(page < 1 || limit < 1){
        return res.status(400).json({error: "La page et la limite doivent etre supérieures a 1"})
    }

    const start = (page - 1) * limit;
    const data = STUDENTS.slice(start, start + limit);

    return res.status(200).json({
        total: STUDENTS.length,
        page,
        limit,
        data
    });
}

/*------------------------------------------------------------
ONE STUDENT BY ID
------------------------------------------------------------*/
export const getStudentById = (req, res) => {
    const ID = req.params.id;
    const student = STUDENTS.find(s => s.id === ID);

    if(!student){
        return res.status(404).json({error: `Aucun student trouvé avec ce id ${ID}`})
    }

const notes = ENROLLMENTS.filter(e => e.studentId === ID)
    

    return res.status(200).json({
        student: student,
        notes: notes
    })
}