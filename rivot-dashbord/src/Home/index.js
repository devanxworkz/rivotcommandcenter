import React, { useEffect, useState } from "react";
import axios from "axios";

const Home = () => {
  const [data, setData] = useState([]);

  useEffect(() => {
    axios.get("http://103.174.148.224/datafetch.php")
      .then(res => setData(res.data))
    //   console.log(rs.data)
      .catch(err => console.error("Error fetching data:", err));
  }, []);

  return (
    <div>
      <h2>Server Data</h2>
      <pre>{JSON.stringify(data, null, 2)}</pre>
    </div>
  );
};

export default Home;
