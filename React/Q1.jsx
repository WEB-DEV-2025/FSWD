import React from "react"; 
function Greeting(props) { 
    return <h2>Hello {props.name}, Welcome!</h2>; 
}
function App() { 
    return ( 
        <div> 
            <Greeting name="Shalini" /> 
            <Greeting name="Amit" /> 
        </div> 
    ); 
} 

export default App;