<?php

class zindb extends DB
{
    
    public function __construct()
	{
		parent::DB();
		$salt		=	"anderson1993";
		$select	=	$from	=	$where	=	$order	=	$insert	=	$values	=	$limit	=	$groupby	=	array();
	}
	

    public function getTourKeywords($tourID){
        $sql	=	"SELECT KeywordID FROM tour_keywords WHERE `TourID`='$tourID' ";
        $result	=	$this->run($sql);
        $keywords	=	array();
        if($result !== false) {
            foreach($result as $row) {
                $keywords[]	=	$row['KeywordID'];
            }
        }

        // debug($keywords);

        return $keywords;
    }

    public function saveTourKeywords($tourID, $keywords){
        // die("1");

        $deleteExistingKeywordsSql	=	"DELETE FROM tour_keywords WHERE `TourID`='$tourID' ";
        $deleteExistingKeywordsSqlResult = parent::run($deleteExistingKeywordsSql);
        
    

        foreach($keywords as $keyword) {
            $insert	=	array(
                'TourID'	=>	$tourID,
                'KeywordID'	=>	$keyword
            );
            $this->insert('tour_keywords', $insert);
        }
        
        return true;
    }

}
?>