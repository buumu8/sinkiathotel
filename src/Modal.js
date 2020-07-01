import React from 'react';
import './Modal.css';

function Modal(props){

  const { show, children, handleClose} = props;
  const showHideClassName = show ? "modal display-block" : "modal display-none";

  	return (
  		<div className={showHideClassName}>
	      <section className="modal-main black">
	      	<a href='tap to close' className='no-underline f7 fw1 i fixed top-1 right-1 bg-transparent flex-left gray' id='closeButtonTop' onClick={handleClose}>CLOSE</a>
	        {children}
	      </section>
	    </div>
	    );	
 }

export default Modal;