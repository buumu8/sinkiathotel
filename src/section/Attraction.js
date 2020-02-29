import React from 'react';


function Attraction(props) {
	return (
		<div className='attraction w3-animate-opacity'>
		    			{props.langageSwitch()}
		    			<div className='flex justify-start ma3'>
		    				<div className='flex flex-row items-center'>
		    					<div 
									className='bg-black yellow dib br3 pa3 mt2 mb2 bw2 shadow-5 o-80'
									onClick={()=>props.showSection('home')}>
									<img className='o-100 w4' src={props.logo} alt='Sinkiat Thani Hotel'/>
						    	</div>
				    			<div className='flex justify-around'>
					    			{props.contentSwitch()}
				    			</div>
		    				</div>
		    			</div>
		    			<div className='fixed bottom-2 w-100'>
			    			<div className='w-100 h-60 bg-black white o-80 dib tc pa3 mt2 mb2 bw2 shadow-5 '>
		    				{
				    					props.language === 'TH' ? `gallery` 
				    					: props.language === 'ZN' ? '網站已在建設之中' 
				    					: props.language === 'CN' ? '网站已在建设之中'
				    					: props.language === 'JP' ? '工事中'
				    					: `Under Construction`
				    				}
				    		</div>
				    	</div>
				    </div>
	);
}

export default Attraction;