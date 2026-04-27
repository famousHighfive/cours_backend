export const isAdmin = (req, res, next) => {
    const admin = false;
    // const admin = true;

    if(!admin){
        return res.status(403).json({msg: "Accès non autorisé !"});
    }
    next()
}