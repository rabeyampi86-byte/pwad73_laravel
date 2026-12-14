import Navbar from '@/Components/Navbar'
import React from 'react'

function Home(props) {
  const {cakes, students, title, msg} = props;
  return (
    <>
    <Navbar />
    <br />
    <h1>This is Home page</h1>  
    {/* {console.log(props)} */}
    {cakes.map((x)=>(
      <ul>
     <li>{x}</li>
     </ul>
    )
    )}
    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Excepturi quae quis, perspiciatis adipisci dolor quibusdam, sapiente, tempora eaque tempore amet saepe dignissimos cumque aliquid dolorem nulla! Nam rerum animi dolorum quis non aliquam corrupti, possimus dicta ipsa numquam error earum eaque eos a nisi ullam, aperiam, nemo pariatur!</p>
    {/* {props.msg}
    <br />
    {props.title} */}
    <br />
      <table border={1}> 
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Address</th>
      </tr>
      {students.map((student)=>(
      <tr key={student.id}>
        <td>{student.id}</td>
        <td>{student.name}</td>
        <td>{student.email}</td>
        <td>{student.address}</td>
      </tr>
    ))}
    </table>
    </>
  )
}

export default Home