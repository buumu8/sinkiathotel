import React from 'react';
import './Modal.css';

function Modal(props){

  const { show, children, handleClose} = props;
  const showHideClassName = show ? "modal display-block" : "modal display-none";

  	return (
  		<div className={showHideClassName}>
	      <section className="modal-main black">
	      	<button className='fixed top-2 right-2 bg-transparent flex-left b--black black' id='closeButtonTop' onClick={handleClose} title='Click to close'>X</button>
	        {children}
	      </section>
	    </div>
	    );	
 }

export default Modal;