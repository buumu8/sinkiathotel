import React, {useRef} from 'react';
import './Modal.css';
import useOutsideClick from "./useOutsideClick";

function Modal(props){

  const { show, children, handleClose, buttonText} = props;
  const showHideClassName = show ? "modal display-block" : "modal display-none";

  const ref = useRef();

  useOutsideClick(ref, () => {
      handleClose();
   });

  	return (
  		<div className={showHideClassName}>
	      <section className="modal-main black">
	      	<button className='no-underline ba b--transparent f7 fw1 i fixed top-1 right-1 bg-transparent flex-left gray' id='closeButtonTop' onClick={handleClose}>CLOSE</button>
	        <div ref={ref} className='ma2'>
	        	{children}
	        </div>
	        <a href='https://forms.gle/W3XmcrWNd1CwPbAe6' className='no-underline flex-start br3 pa2 ma3 bg-yellow b--yellow' id='submitButton' >{buttonText}</a>
	        <button className={`flex-end br3 pa2 bg-gray b--gray dn`} id='closeButtonBtm' onClick={handleClose}>ปิด ｜ CLOSE</button>
	      </section>
	    </div>
	    );	
 }

export default Modal;