const express = require("express")
const mysql = require("mysql2")
const cors = require("cors")

const app = express()

app.use(cors())
app.use(express.json())
app.use(express.static("public"))

/* MYSQL CONNECTION */

const db = mysql.createConnection({
host:"localhost",
user:"root",
password:"",
database:"crowdfunding"
})

db.connect((err)=>{
if(err){
console.log("Database error:",err)
}else{
console.log("MySQL Connected")
}
})

/* CREATE CAMPAIGN */

app.post("/createCampaign",(req,res)=>{

const {title,description,goalAmount} = req.body

const sql = `
INSERT INTO campaigns (title,description,goal_amount,raised_amount,category)
VALUES (?,?,?,?,?)
`

db.query(sql,[title,description,goalAmount,0,"general"],(err,result)=>{

if(err){
console.log(err)
res.status(500).json({message:"Campaign creation failed"})
}else{
res.json({message:"Campaign Created"})
}

})

})

/* GET CAMPAIGNS */

app.get("/campaigns",(req,res)=>{

const sql = "SELECT * FROM campaigns"

db.query(sql,(err,result)=>{

if(err){
console.log(err)
res.status(500).json({message:"Fetch error"})
}else{
res.json(result)
}

})

})

/* DELETE CAMPAIGN */

app.delete("/deleteCampaign/:id",(req,res)=>{

const id = req.params.id

const sql = "DELETE FROM campaigns WHERE id=?"

db.query(sql,[id],(err,result)=>{

if(err){
console.log(err)
res.status(500).json({message:"Delete failed"})
}else{
res.json({message:"Campaign deleted successfully"})
}

})

})

/* EDIT CAMPAIGN */

app.put("/editCampaign/:id",(req,res)=>{

const id = req.params.id
const {title,description} = req.body

const sql = "UPDATE campaigns SET title=?, description=? WHERE id=?"

db.query(sql,[title,description,id],(err,result)=>{

if(err){
console.log(err)
res.status(500).json({message:"Update failed"})
}else{
res.json({message:"Campaign updated"})
}

})

})

/* DONATE (simulate fundraising) */

app.post("/donate/:id",(req,res)=>{

const id = req.params.id

const sql = "UPDATE campaigns SET raised_amount = raised_amount + 100 WHERE id=?"

db.query(sql,[id],(err,result)=>{

if(err){
console.log(err)
res.status(500).json({message:"Donation failed"})
}else{
res.json({message:"₹100 Donated"})
}

})

})

/* START SERVER */

app.listen(5000,()=>{
console.log("Server running on port 5000")
})