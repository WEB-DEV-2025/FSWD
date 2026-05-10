import React, { Component } from "react"; 
class Counter extends Component { 
    constructor(props) { 
        super(props); 
        this.state = { 
            count: 0 
        }; 
    } 
    increase = () => { 
        this.setState({ count: this.state.count + 1 }); 
    }; 
    decrease = () => { 
        this.setState({ count: this.state.count - 1 }); 
    }; 
    render() { 
        return ( 
            <div style={{ textAlign: "center", marginTop: "50px" }}> 
                <h2>Counter: {this.state.count}</h2> 
                <button onClick={this.increase}>Increase</button> 
                <button onClick={this.decrease} style={{ marginLeft: "10px" }}> Decrease </button> 
            </div> 
        ); 
    } 
} 
export default Counter;