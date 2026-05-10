import React, { useState, useEffect } from "react"; 
function Clock() { 
    const [time, setTime] = useState(new Date()); 
    useEffect(() => { 
        const timer = setInterval(() => { 
            setTime(new Date()); 
        }, 1000); 
        return () => clearInterval(timer); // cleanup 
    }, []); 
    
    return ( 
        <div style={{ textAlign: "center", marginTop: "50px" }}> 
            <h2>Current Time:</h2> 
            <h3>{time.toLocaleTimeString()}</h3> 
            <h2>Current Date:</h2> 
            <h3>{time.toLocaleDateString()}</h3> 
        </div> 
    );
}
export default Clock;