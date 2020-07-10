import React, {useRef} from 'react';
import './Booknow.css';
import useOutsideClick from "../useOutsideClick";

function BooknowModal(props){

  const { show, handleClose, language} = props;
  const showHideClassName = show ? "modal display-block" : "modal display-none";

  const ref = useRef();

  useOutsideClick(ref, () => {
      handleClose();
   });



  	return (
  		<div className={showHideClassName}>
	      <section className="modal-main black">
	      	<button className='no-underline ba b--transparent f7 fw1 i fixed top-1 right-1 bg-transparent flex-left gray' id='closeButtonTop' onClick={handleClose}>CLOSE</button>
	        <div ref={ref}>
	        	{
	        		language === 'TH' ? 
	        			<div className='f3 flex flex-column'>
    							<div><b>เงื่อนไขและข้อตกลงในการใช้บริการ</b></div>
    							<div className='f5 ba br3 b--black black'>

    							</div>
    							<div><b>นโยบายความเป็นส่วนตัว</b></div>
    							<div className='f5 ba br3 b--black black'>

    							</div>
    							<div><b>นโยบายการคุ้มครองข้อมูล</b></div>
    							<div className='f5 ba br3 b--black black'>

    							</div>
    							<div><b>นโยบายการคืนเงิน</b></div>
    							<div className='f5 ba br3 b--black black'>
    								คืนเงินเต็มจำนวน หากแจ้งก่อนวันทำการเข้าพัก 7 วันทำการ โดยต้องแสดงหลักฐานสาเหตุที่ไม่สามารถเข้าพักได้
    							</div>
    						</div>
		        	:
		        		<div className='flex flex-column'>
		    					<div><b>Term&Condition</b></div>
		    					<div className='f5 ba br3 b--black black'>

		    					</div>
		    					<div><b>Privacy Policy</b></div>
		    					<div className='f5 ba br3 b--black black'>

		    					</div>
		    					<div><b>Personal Information Policy</b></div>
		    					<div className='f5 ba br3 b--black black'>

		    					</div>
		    					<div><b>Refund Policy</b></div>
		    					<div className='f5 ba br3 b--black black'>
		    						100% Refund 7 days prior of reservation date, when presents enough evident of absent.
		    					</div>
		    				</div>
		        }
	        </div>
	        <button className={`flex-end br3 pa2 bg-gray b--gray dn`} id='closeButtonBtm' onClick={handleClose}>ปิด ｜ CLOSE</button>
	      </section>
	    </div>
	    );	
 }

export default BooknowModal;